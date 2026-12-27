# Upgrade Guide

## From 1.x to 2.0.0

2.0.0 requires **PHP 8.5** and runs on 8.6. What `getElements()` gives does not change. On PHP 8.2 to 8.4, stay on
the 1.1 line (`^1.1`): it still gets fixes.

If you only register the package's managers and call `set()` / `sets()`, there is nothing to change, unless you use
a removed key.

### Removed

| 1.x | 2.0.0 |
|---|---|
| key `availibility`, `OgManager::setAvailibility()` | key `availability`, `OgManager::setAvailability()` |
| `GoogleManager::setRobots()` (it did nothing) | `BaseManager` writes `robots` |

An unknown key is ignored without a notice: look for `availibility` in your code before you update.

### Your own managers

- `Manager` is abstract, and `$container` is `protected Metas $container`: a class that declares it again must give
  it the same type.
- `ManagerInterface::setContainer()` and every manager setter return `static`. A class that overrides one, or
  implements the interface, declares it too:

```php
// 1.x
public function setTitle(string $title)
// 2.0.0
public function setTitle(string $title): static
```

### Also in 2.0.0

- The 11th theme-color throws a `JDZ\Metas\MetasException`. It extends `\Exception`: a `catch (\Exception)` still
  catches it.
- `declare(strict_types=1)` in every file. `set()` and `sets()` still take numbers, booleans and Stringables; an
  array is a `TypeError`, as before.
- PHPUnit 13 for the package's own tests.
