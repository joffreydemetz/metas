<?php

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
    public const TITLE_LIMIT_LENGTH = 90;
    public const DESCRIPTION_LIMIT_LENGTH = 200;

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
     *
     * @return $this
     */
    public function addNamespace(string $ns)
    {
        $this->ns[] = trim($ns);
        return $this;
    }

    /**
     * The namespaces added, once each, space-separated.
     *
     * @return string
     */
    public function getNamespaces()
    {
        return implode(' ', \array_values(\array_unique($this->ns)));
    }

    /**
     * Add a manager: its set<Key>() methods become keys of set().
     *
     * @return $this
     */
    public function register(ManagerInterface $manager)
    {
        $manager->setContainer($this);
        $this->managers[] = $manager;
        return $this;
    }

    /**
     * set() each key.
     *
     * @param array<string, string|null>  $properties
     * @return $this
     */
    public function sets(array $properties)
    {
        foreach ($properties as $key => $value) {
            $this->set($key, $value);
        }
        return $this;
    }

    /**
     * Give a value to every manager that knows the key (kebab-case or snake_case:
     * `site-name` and `site_name` both call setSiteName()).
     *
     * The value is cleaned (tags stripped, entities decoded, white space collapsed,
     * `"` replaced by a space) and cut to its `<key>_limit`. It is text, not HTML:
     * the view escapes it. null and '' set nothing; '0' is a value (1.1.0).
     *
     * @return $this
     */
    public function set(string $key, ?string $value)
    {
        if (null === $value || '' === $value) {
            return $this;
        }

        $value = $this->cleanText($value);

        if ('' === $value) {
            return $this;
        }

        if (isset($this->config[$key . '_limit'])) {
            $value = $this->cutText($value, $this->config[$key . '_limit']);
        }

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
     * @return $this
     */
    public function setTag(string $tag, string $content, array $attrs = [])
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
     *
     * @return $this
     */
    public function setBase(string $href)
    {
        $position = $this->guessElementPosition('base');

        $this->elements[$position] = $this->element('base', [
            'href' => $href,
        ]);

        return $this;
    }

    /**
     * `<title>`.
     *
     * @return $this
     */
    public function setTitle(string $title)
    {
        $this->setTag('title', $title);
        return $this;
    }

    /**
     * `<meta name content>`; a second call with the same name replaces it (theme-color
     * excepted: up to 10, in call order).
     *
     * @param array<string, string>  $attrs  more attributes (media...)
     * @return $this
     *
     * @throws \Exception  The 11th theme-color.
     */
    public function setMetaName(string $name, string $content, array $attrs = [])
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
     * @return $this
     */
    public function setMetaProperty(string $property, string $content, array $attrs = [])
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
     *
     * @return $this
     */
    public function setMetaHttpEquiv(string $httpEquiv, string $content)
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
     *
     * @return $this
     */
    public function setCharset(string $charset)
    {
        $position = $this->guessElementPosition('charset');

        $this->elements[$position] = $this->element('meta', [
            'charset' => $charset,
        ]);

        return $this;
    }

    /**
     * `<link rel href>`.
     *
     * @return $this
     */
    public function setLink(string $rel, string $href)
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
     * `['tag' => string, 'closed' => bool, 'content' => string, 'attrs' => array]`
     * (closed and content on every element since 1.1.0). Nothing is escaped.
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

    private function guessElementPosition(string $element, bool $multiple = false): string
    {
        $position = 0;
        $minimum  = 500;
        $arrayPosition = 1;

        if (preg_match("/^og:.+$/", $element)) {
            $minimum = 300;
        } elseif (preg_match("/^twitter:.+$/", $element)) {
            $minimum = 350;
        } elseif (preg_match("/^product:.+$/", $element)) {
            $minimum = 400;
        } elseif ('theme-color' === $element) {
            $multiple = true;
            $position = 130;
        } else {
            switch ($element) {
                case 'base':
                    $position = 1;
                    break;

                case 'charset':
                    $position = 2;
                    break;

                case 'viewport':
                    $position = 3;
                    break;

                case 'fragment':
                    $position = 4;
                    break;

                case 'X-UA-Compatible':
                    $position = 8;
                    break;

                case 'Content-Style-Type':
                    $position = 9;
                    break;

                case 'Content-Script-Type':
                    $position = 10;
                    break;

                case 'canonical':
                    $position = 11;
                    break;

                case 'robots':
                    $position = 12;
                    break;

                case 'googlebot':
                    $position = 13;
                    break;

                case 'description':
                    $position = 20;
                    break;

                case 'keywords':
                    $position = 21;
                    break;

                case 'author':
                    $position = 22;
                    break;

                case 'generator':
                    $position = 23;
                    break;

                case 'expires':
                    $position = 30;
                    break;

                case 'cache-control':
                    $position = 31;
                    break;

                case 'msapplication-tilecolor':
                    $position = 40;
                    break;

                case 'image_src':
                    $position = 41;
                    break;

                case 'application-name':
                    $position = 100;
                    break;

                case 'mobile-web-app-capable':
                    $position = 101;
                    break;

                case 'apple-mobile-web-app-title':
                    $position = 110;
                    break;

                case 'apple-mobile-web-app-capable':
                    $position = 111;
                    break;

                case 'apple-mobile-web-app-status-bar-style':
                    $position = 112;
                    break;

                case 'msapplication-config':
                    $position = 113;
                    break;

                case 'google-site-verification':
                    $position = 120;
                    break;

                case 'google':
                    $position = 121;
                    break;

                case 'title':
                    $position = 199;
                    break;

                case 'prefetch':
                    $position = 200;
                    break;

                case 'preconnect':
                    $position = 201;
                    break;
            }
        }

        if (0 === $position) {
            // every key starts with its 3-digit position (the element name may hold digits too)
            $taken = [];
            foreach (\array_keys($this->elements) as $key) {
                $taken[(int) \substr($key, 0, 3)] = true;
            }

            for ($_position = $minimum; $_position < 1000; $_position++) {
                // the same element again takes its own place back
                if (isset($this->elements[\str_pad((string) $_position, 3, '0', \STR_PAD_LEFT) . $element])) {
                    $position = $_position;
                    break;
                }

                if (isset($taken[$_position])) {
                    continue;
                }

                $position = $_position;
                break;
            }
        }

        // for metas arrays (two-digit index, so the 10th sorts after the 9th)
        if (true === $multiple) {
            $pos = false;
            while ($arrayPosition <= 10) {
                $_pos = str_pad((string) $position, 3, '0', STR_PAD_LEFT) . $element . str_pad((string) $arrayPosition, 2, '0', STR_PAD_LEFT);

                if (!isset($this->elements[$_pos])) {
                    $pos = $_pos;
                    break;
                }

                $arrayPosition++;
            }

            if (false === $pos) {
                throw new \Exception('Not more than 10 elements per meta tag');
            }
        } else {
            $pos = \str_pad((string) $position, 3, '0', \STR_PAD_LEFT) . $element;
        }

        return $pos;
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
        $str = (string) \preg_replace("/[\r\n\s]+/", ' ', $str);
        $str = \html_entity_decode($str);
        $str = str_replace('"', ' ', $str);
        $str = trim($str);
        return $str;
    }

    /**
     * Cut a text to a limit, at a word boundary, with "...". A limit is an int or
     * a numeric string (1.1.0; a string was read as a config key and the text came
     * back uncut); under 4 there is no room for "...": a hard cut; 0 or less, no cut.
     *
     * @param int|string  $key  the limit, or a config key whose `<key>_limit` is the limit
     */
    private function cutText(string $text, string|int $key): string
    {
        if ('' === $text) {
            return $text;
        }

        if (\is_string($key) && !\is_numeric($key)) {
            if (!isset($this->config[$key . '_limit'])) {
                return $text;
            }

            $key = $this->config[$key . '_limit'];
        }

        if (!\is_numeric($key) || ($limit = (int) $key) <= 0) {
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
