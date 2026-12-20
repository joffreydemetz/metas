# Changelog

## 1.1.0 — 2026-12-20

PHP 8.2 to 8.6 compatibility; still `php >=8.2`. Read [UPGRADE.md](UPGRADE.md) for what 2.0.0 changes.

- `Metas::knows(string $key): bool`: whether a registered manager takes a key. An unknown key is still ignored without a notice.
- OgManager: the key `availability` (`setAvailability()`) writes `og:availability`. Only the misspelt `availibility` did; `setAvailibility()` stays as a deprecated alias.
- ProductManager writes `product:price:amount` and `product:price:currency`, the Open Graph product names. They were `product:price.amount` and `product:price.currency`.
- `set()` keeps the value `'0'` (a price or a count of zero); it was dropped like `''` and `null`.
- `set('container', ...)` is ignored: it reached `Manager::setContainer()` and threw a `TypeError`.
- A `<key>_limit` given as a numeric string (`'60'`, from YAML or an env) cuts the text; it was ignored. A limit under 4 is a hard cut without `...`, and 0 or less means no cut (both gave a garbled text).
- `pinterest-block-rich-pins` follows its value: `0`, `false`, `no` or `off` writes nothing. Any value wrote `pinterest-rich-pin` = `false`.
- Every element has `closed` and `content` (`false` and `''` for a void element); only `setTag()` elements had them. Templates reading `element.closed` render the same.
- Only a name starting with `og:` sorts with the Open Graph properties (`xog:y` did too); the dead `msapplication-titlecolor` position is gone.
- Deprecated, removed in 2.0.0: `OgManager::setAvailibility()`, `GoogleManager::setRobots()` (a no-op: BaseManager writes `robots`).
- `ext-mbstring` is required (the cut uses `mb_*`).
- Docblocks on every class and method: the key to method convention, the cleaning, the limits, the head order.
- README: requirements, the keys per manager, the API, an escaping renderer (values are decoded text; the view escapes them). The keys `ua-compatible`, `mobile-web-app-title` and `mobile-web-app-status-bar-style` matched no method: `x-ua-compatible`, `application-name` and `apple-mobile-web-app-status-bar-style` now; `$baseUrl` ends with a slash.
- Example: the same keys, every manager registered, escaped output, no `exit()`.
- composer.json keywords. PHPUnit fails on a deprecation.

## 1.0.4 — 2026-10-10

- A meta name holding a digit was duplicated (or warned) instead of replaced.
- theme-color takes 10 values, in call order.

## 1.0.3 — 2026-10-10

- Twitter cards are `name=` metas (they were `property=`).
- jdz/data `^2.0` (dev); PHPUnit config.

## 1.0.2 — 2026-04-09

- Unit tests; README cleanup.

## 1.0.1 — 2025-03-06

- File headers, licence, README and example.

## 1.0.0 — 2025-01-07

- First release.
