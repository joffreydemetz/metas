# JDZ Metas manager

The `<head>` elements of a web page (title, metas, links), built from key/value pairs and returned in a fixed head order.

## Requirements

- PHP 8.5 or later (tested on 8.5 and 8.6); on PHP 8.2 to 8.4, use the 1.1 line (`^1.1`)
- ext-mbstring

## Installation

```sh
composer require jdz/metas
```

## How it works

Register the managers you want, then give values by key. A key is the name of a manager method in kebab-case (or snake_case): `site-name` calls `setSiteName()` on every registered manager that has it, so `title` writes both `<title>` (BaseManager) and `og:title` (OgManager).

- A value is cleaned before it reaches a manager: tags stripped, entities decoded, white space collapsed, `"` replaced by a space. It is plain text, so escape it when you render it (see [Rendering](#rendering)).
- `null`, `''` and `false` set nothing; `'0'` is a value. A number, `true` or a `Stringable` is written as its string.
- `title`, `seo-title` and `description` are cut to 90, 90 and 200 characters, at a word boundary, with `...`. Set your own limits with `<key>_limit` in the constructor config (an int or a numeric string; 0 disables the cut).
- A key no registered manager knows is ignored without a notice. `knows($key)` tells you whether one does.

```php
use JDZ\Metas\Metas;
use JDZ\Metas\Manager\BaseManager;
use JDZ\Metas\Manager\OgManager;

$metas = (new Metas(['description_limit' => 160]))
    ->register(new BaseManager())
    ->register(new OgManager());

$metas->sets([
    'title' => 'Page title',
    'description' => 'My page description',
    'url' => 'https://example.com/page/',
    'site-name' => 'My website',
]);

$metas->knows('site-name');   // true
$metas->knows('twitter-card'); // false: TwitterManager is not registered

$elements = $metas->getElements();
$prefix = $metas->getNamespaces(); // og: http://ogp.me/ns#
```

## Keys per manager

| Manager | Keys |
|---|---|
| `BaseManager` | title, base, charset, x-ua-compatible, cache-control, expires, content-style-type, content-script-type, fragment, description, keywords, generator, robots, viewport, author, url (canonical link), application-name, mobile-web-app-capable, theme-color, theme-light-color, theme-dark-color, prefetch, preconnect |
| `OgManager` | title, url, description, image, site-name, type, locale, brand, availability, standard-price-amount |
| `TwitterManager` | twitter-card, twitter-creator, twitter-site |
| `ArticleManager` | author, section, published-time, modified-time |
| `ProductManager` | plural-title, price-amount, price-currency |
| `AppleManager($appleAppSupport)` | application-name, mobile-web-app-capable, apple-mobile-web-app-status-bar-style |
| `MsManager($msBrowserConfigSupport)` | msapplication-config, theme-color |
| `GoogleManager` | google-site-verification, google |
| `FacebookManager` | facebook-admins, facebook-app-id |
| `PinterestManager` | pinterest, pinterest-domain-verify, pinterest-block-rich-pins |

- `theme-color`, `theme-light-color` and `theme-dark-color` share one name: up to 10 theme-color metas, in call order; the 11th throws a `MetasException`.
- `price-amount` and `standard-price-amount` are written with two decimals (`29.9` gives `29.90`).
- `pinterest-block-rich-pins`: any value but `0`, `false`, `no` or `off` writes `pinterest-rich-pin` = `false`.

A manager is any class implementing `ManagerInterface` (extend `Manager`): its public `set<Key>(string $value)` methods are its keys (`set()` always gives them a string), and it writes through the container (`setTag`, `setMetaName`, `setMetaProperty`, `setMetaHttpEquiv`, `setLink`...).

## API

| Method | Does |
|---|---|
| `__construct(array $config = [])` | `<key>_limit` entries |
| `register(ManagerInterface $manager)` | adds a manager |
| `set(string $key, string\|int\|float\|bool\|\Stringable\|null $value)` / `sets(array $properties)` | gives values by key |
| `knows(string $key): bool` | whether a registered manager takes the key |
| `getElements(): array` | the elements, in head order |
| `getNamespaces(): string` | the `prefix` attribute value (`og: http://ogp.me/ns#`) |
| `setTitle()`, `setBase()`, `setCharset()`, `setTag()`, `setMetaName()`, `setMetaProperty()`, `setMetaHttpEquiv()`, `setLink()`, `addNamespace()` | write one element directly (no cleaning, no limit) |

Head order: base, charset, viewport, fragment, http-equiv metas, canonical, robots, description, keywords, author, generator, application metas, theme-color, title, prefetch, preconnect, then `og:*`, `twitter:*`, `product:*` and every other element in call order. Setting an element twice replaces it.

## Rendering

Each element is `['tag' => string, 'closed' => bool, 'content' => string, 'attrs' => array]`. Nothing is escaped:

```php
function printHead(array $elements): string
{
    $head = '';
    foreach ($elements as $element) {
        $head .= '<' . $element['tag'];
        foreach ($element['attrs'] as $name => $value) {
            $head .= ' ' . $name . '="' . htmlspecialchars($value, ENT_QUOTES) . '"';
        }

        if ($element['closed']) {
            $head .= '>' . htmlspecialchars($element['content']) . '</' . $element['tag'] . '>' . "\n";
        } else {
            $head .= '>' . "\n";
        }
    }
    return $head;
}

echo '<html prefix="' . htmlspecialchars($metas->getNamespaces()) . '">';
echo '<head>' . printHead($metas->getElements()) . '</head>';
```

A full example with every manager is in [examples/example.php](examples/example.php) (it uses `jdz/data`, a dev dependency).

## Changelog and upgrade

See [CHANGELOG.md](CHANGELOG.md). Coming from 1.x: read [UPGRADE.md](UPGRADE.md).

## License

This project is licensed under the MIT License - see the LICENSE file for details.

## Author

Joffrey Demetz - joffreydemetz.com
