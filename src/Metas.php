<?php

declare(strict_types=1);

/**
 * (c) Joffrey Demetz <joffrey.demetz@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace JDZ\Metas;

use JDZ\Metas\Manager\ManagerInterface;

/**
 * The `<head>` elements of a page, in a fixed head order.
 *
 * Register managers (BaseManager, OgManager, TwitterManager...), then give
 * values by key: set('site-name', 'X') calls setSiteName('X') on every manager
 * that has it. A key no manager knows is ignored (see knows()). Read the result
 * with getElements(); rendering, and escaping, belong to the view.
 */
class Metas
{
    public const int TITLE_LIMIT_LENGTH = 90;
    public const int DESCRIPTION_LIMIT_LENGTH = 200;

    /** The elements with a fixed place in the head; the others follow, by prefix then in call order. */
    private const array POSITIONS = [
        'base' => 1,
        'charset' => 2,
        'viewport' => 3,
        'fragment' => 4,
        'X-UA-Compatible' => 8,
        'Content-Style-Type' => 9,
        'Content-Script-Type' => 10,
        'canonical' => 11,
        'robots' => 12,
        'googlebot' => 13,
        'description' => 20,
        'keywords' => 21,
        'author' => 22,
        'generator' => 23,
        'expires' => 30,
        'cache-control' => 31,
        'msapplication-tilecolor' => 40,
        'image_src' => 41,
        'application-name' => 100,
        'mobile-web-app-capable' => 101,
        'apple-mobile-web-app-title' => 110,
        'apple-mobile-web-app-capable' => 111,
        'apple-mobile-web-app-status-bar-style' => 112,
        'msapplication-config' => 113,
        'google-site-verification' => 120,
        'google' => 121,
        'theme-color' => 130,
        'title' => 199,
        'prefetch' => 200,
        'preconnect' => 201,
    ];

    /** @var array<string, int|string> */
    private array $config;

    /** @var ManagerInterface[] */
    private array $managers = [];
    /** @var array<string, array{tag: string, closed: bool, content: string, attrs: array<string, string>}> */
    private array $elements = [];
    /** @var string[] */
    private array $ns = [];

    /**
     * @param array<string, int|string>  $config  `<key>_limit` entries: the length a value of that key is cut to
     *                                           (title_limit, seo-title_limit: 90, description_limit: 200).
     *                                           An int or a numeric string; 0 or less, no cut.
     */
    public function __construct(array $config = [])
    {
        $this->config = array_merge([
            'title_limit' => self::TITLE_LIMIT_LENGTH,
            'seo-title_limit' => self::TITLE_LIMIT_LENGTH,
            'description_limit' => self::DESCRIPTION_LIMIT_LENGTH,
        ], $config);
    }

    /**
     * A namespace for the `<html prefix>` / `<head prefix>` attribute (`og: http://ogp.me/ns#`).
     */
    public function addNamespace(string $ns): static
    {
        $this->ns[] = trim($ns);
        return $this;
    }

    /**
     * The namespaces added, once each, space-separated.
     */
    public function getNamespaces(): string
    {
        return implode(' ', \array_values(\array_unique($this->ns)));
    }

    /**
     * Add a manager: its set<Key>() methods become keys of set().
     */
    public function register(ManagerInterface $manager): static
    {
        $manager->setContainer($this);
        $this->managers[] = $manager;
        return $this;
    }

    /**
     * set() each key.
     *
     * @param array<string|int|float|bool|\Stringable|null>  $properties
     */
    public function sets(array $properties): static
    {
        foreach ($properties as $key => $value) {
            // a numeric key comes back from the array as an int
            $this->set((string) $key, $value);
        }
        return $this;
    }

    /**
     * Give a value to every manager that knows the key (kebab-case or snake_case:
     * `site-name` and `site_name` both call setSiteName()).
     *
     * The value is cleaned (tags stripped, entities decoded, white space collapsed,
     * `"` replaced by a space) and cut to its `<key>_limit`. It is text, not HTML:
     * the view escapes it. null, '' and false set nothing; '0' is a value. A number, true
     * or a Stringable is written as its string.
     */
    public function set(string $key, string|int|float|bool|\Stringable|null $value): static
    {
        $value = $this->cleanText((string) $value);

        if ('' === $value) {
            return $this;
        }

        $value = $this->cutText($value, (int) ($this->config[$key . '_limit'] ?? 0));

        if (null === ($method = $this->methodFor($key))) {
            return $this;
        }

        foreach ($this->managers as $manager) {
            if (method_exists($manager, $method)) {
                $manager->{$method}($value);
            }
        }

        return $this;
    }

    /**
     * Whether a registered manager takes the key (set() ignores the others).
     */
    public function knows(string $key): bool
    {
        if (null === ($method = $this->methodFor($key))) {
            return false;
        }

        foreach ($this->managers as $manager) {
            if (method_exists($manager, $method)) {
                return true;
            }
        }

        return false;
    }

    /**
     * An element with content and a closing tag (`<title>…</title>`).
     *
     * @param array<string, string>  $attrs
     */
    public function setTag(string $tag, string $content, array $attrs = []): static
    {
        $position = $this->guessElementPosition($tag);

        $this->elements[$position] = [
            'tag' => $tag,
            'closed' => true,
            'content' => $content,
            'attrs' => $attrs,
        ];

        return $this;
    }

    /**
     * `<base href>`.
     */
    public function setBase(string $href): static
    {
        $position = $this->guessElementPosition('base');

        $this->elements[$position] = $this->element('base', [
            'href' => $href,
        ]);

        return $this;
    }

    /**
     * `<title>`.
     */
    public function setTitle(string $title): static
    {
        $this->setTag('title', $title);
        return $this;
    }

    /**
     * `<meta name content>`; a second call with the same name replaces it (theme-color
     * excepted: up to 10, in call order).
     *
     * @param array<string, string>  $attrs  more attributes (media...)
     *
     * @throws MetasException  The 11th theme-color.
     */
    public function setMetaName(string $name, string $content, array $attrs = []): static
    {
        $position = $this->guessElementPosition($name);

        $attrs = array_merge([
            'name' => $name,
            'content' => $content,
        ], $attrs);

        $this->elements[$position] = $this->element('meta', $attrs);

        return $this;
    }

    /**
     * `<meta property content>` (Open Graph, product, article...).
     *
     * @param array<string, string>  $attrs
     */
    public function setMetaProperty(string $property, string $content, array $attrs = []): static
    {
        $position = $this->guessElementPosition($property);

        $attrs = array_merge([
            'property' => $property,
            'content' => $content,
        ], $attrs);

        $this->elements[$position] = $this->element('meta', $attrs);

        return $this;
    }

    /**
     * `<meta http-equiv content>`.
     */
    public function setMetaHttpEquiv(string $httpEquiv, string $content): static
    {
        $position = $this->guessElementPosition($httpEquiv);

        $this->elements[$position] = $this->element('meta', [
            'http-equiv' => $httpEquiv,
            'content' => $content,
        ]);

        return $this;
    }

    /**
     * `<meta charset>`.
     */
    public function setCharset(string $charset): static
    {
        $position = $this->guessElementPosition('charset');

        $this->elements[$position] = $this->element('meta', [
            'charset' => $charset,
        ]);

        return $this;
    }

    /**
     * `<link rel href>`.
     */
    public function setLink(string $rel, string $href): static
    {
        $position = $this->guessElementPosition($rel);

        $this->elements[$position] = $this->element('link', [
            'rel' => $rel,
            'href' => $href,
        ]);

        return $this;
    }

    /**
     * The elements in head order: base, charset, viewport... title, then og:*,
     * twitter:*, product:* and the others in call order. Each is
     * `['tag' => string, 'closed' => bool, 'content' => string, 'attrs' => array]`.
     * Nothing is escaped.
     *
     * @return list<array{tag: string, closed: bool, content: string, attrs: array<string, string>}>
     */
    public function getElements(): array
    {
        \ksort($this->elements);
        return \array_values($this->elements);
    }

    /**
     * The setter of a key: `site-name` / `site_name` -> setSiteName; null for setContainer().
     */
    private function methodFor(string $key): ?string
    {
        $method = str_replace(' ', '', ucwords(str_replace(['-', '_'], ' ', 'set-' . $key)));

        return 0 === \strcasecmp($method, 'setContainer') ? null : $method;
    }

    /**
     * A void element (no content, no closing tag).
     *
     * @param array<string, string>  $attrs
     * @return array{tag: string, closed: bool, content: string, attrs: array<string, string>}
     */
    private function element(string $tag, array $attrs): array
    {
        return [
            'tag' => $tag,
            'closed' => false,
            'content' => '',
            'attrs' => $attrs,
        ];
    }

    /**
     * The key of an element: its 3-digit position in the head, then its name.
     *
     * @throws MetasException  The 11th theme-color.
     */
    private function guessElementPosition(string $element): string
    {
        $position = self::POSITIONS[$element] ?? $this->freePosition($element);
        $key = \sprintf('%03d%s', $position, $element);

        if ('theme-color' !== $element) {
            return $key;
        }

        // up to 10 of them, with a two-digit index so that the 10th sorts after the 9th
        for ($i = 1; $i <= 10; $i++) {
            if (!isset($this->elements[\sprintf('%s%02d', $key, $i)])) {
                return \sprintf('%s%02d', $key, $i);
            }
        }

        throw new MetasException('Not more than 10 elements per meta tag');
    }

    /**
     * The place of an element without a fixed one: its own when it is already there,
     * else the first free one from the start of its group.
     */
    private function freePosition(string $element): int
    {
        $minimum = match (1) {
            \preg_match('/^og:.+$/', $element) => 300,
            \preg_match('/^twitter:.+$/', $element) => 350,
            \preg_match('/^product:.+$/', $element) => 400,
            default => 500,
        };

        // every key starts with its 3-digit position (the element name may hold digits too: an
        // all-digit key is an int)
        $taken = [];
        foreach (\array_keys($this->elements) as $key) {
            $taken[(int) \substr((string) $key, 0, 3)] = true;
        }

        for ($position = $minimum; $position < 1000; $position++) {
            if (isset($this->elements[\sprintf('%03d%s', $position, $element)]) || !isset($taken[$position])) {
                return $position;
            }
        }

        return 0;
    }

    /**
     * Text out of a value: tags stripped, entities decoded, every white space run
     * (\f included) one space, `"` a space, trimmed.
     */
    private function cleanText(string $str): string
    {
        $str = \html_entity_decode($str);
        $str = \strip_tags($str);
        $str = \htmlentities($str);
        $str = (string) \preg_replace('/[ \t\r\n\f\x0B]+/', ' ', $str);
        $str = \html_entity_decode($str);
        $str = \str_replace('"', ' ', $str);
        $str = trim($str);
        return $str;
    }

    /**
     * Cut a text to a limit, at a word boundary, with "...". Under 4 there is no room
     * for "...": a hard cut; 0 or less, no cut.
     */
    private function cutText(string $text, int $limit): string
    {
        if ($limit <= 0) {
            return $text;
        }

        if (\mb_strlen($text) <= $limit) {
            return $text;
        }

        if ($limit < 4) {
            return \mb_substr($text, 0, $limit);
        }

        $text = \mb_substr($text, 0, ($limit -= 3));

        if ($space = \mb_strrpos($text, ' ')) {
            $text = \mb_substr($text, 0, $space);
        }

        return $text . '...';
    }
}
