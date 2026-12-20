# Upgrade Guide

## From 1.x to 2.0.0

2.0.0 requires **PHP 8.5**. Until you move, stay on `^1.1`: 1.1.0 runs on PHP 8.2 to 8.6 without a deprecation and keeps receiving fixes on the `1.1` branch.

### Requirements

- PHP 8.5 or later; ext-mbstring.

### Strict types

Every file declares `strict_types=1`.

### Removed

- `OgManager::setAvailibility()` and the key `availibility`: use `setAvailability()` / `availability` (1.1.0).
- `GoogleManager::setRobots()`: it did nothing; BaseManager writes `robots`.

### Changed

- Fluent methods return `static`, `getNamespaces()` returns `string`, `ManagerInterface::setContainer()` returns `static`. A class overriding a manager setter or implementing `ManagerInterface` declares the same return types.
- `Manager` is abstract and its `$container` is typed `Metas`.
- The 11th theme-color throws a package exception (a subclass of `\Exception`: a `catch (\Exception)` still catches it).
