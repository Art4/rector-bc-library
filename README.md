# rector-bc-library

Backward-compatible Rector rules for library maintainers.

| Library Version | Rector 2.9 | Rector 2.8 | Rector 2.7 | Rector 2.6 | Rector 2.5 |
| --------------- | ---------- | ---------- | ---------- | ---------- | ---------- |
| 1.5             | ✅         | ✅         | ✅         | ⚠️ ≥2.6.7 only[^2] | ❌ |
| 1.4             | ❌         | ✅         | ✅         | ✅         | ⚠️ ≥2.5.8 only[^1][^2] |
| 1.3             | ❌         | ❌         | ✅         | ✅         | ⚠️ ≥2.5.8 only[^1] |
| 1.2             | ❌         | ❌         | ❌         | ✅         | ⚠️ ≥2.5.8 only[^1] |
| 1.1             | ❌         | ❌         | ❌         | ❌         | ⚠️ ≥2.5.8 only[^1] |

[^1]: Rector 2.3.0–2.4.6 and 2.5.0–2.5.7 hit a bug in Rector's own parser bootstrap (`PHPStanContainerMemento` reflecting into a private property that no longer exists on `PHPStan\Parser\RichParser`), which crashes `rector process` outright — this is a Rector-internal bug, not something this library can guard against. Rector 2.3.3 happens to be an isolated exception that works despite sitting in the broken range, but it's too narrow and inconsistent (fails on some PHP versions with an unrelated error) to rely on. This corrects the previous table, which incorrectly listed 2.3 and 2.4 as supported.

[^2]: Rector 2.5.8 to 2.6.6 declare no suitable PHPStan version constraint and fail on every file with `Call to undefined method PhpParser\Node\Expr\FuncCall::isPartialFunctionApplication()` as soon as the newest PHPStan (2.3.7 at the time of writing) is installed. They only run with PHPStan pinned to 2.3.4. Rector 2.6.7 and later work with the newest PHPStan.

## Installation

Install as a development dependency:

```bash
composer require --dev art4/rector-bc-library
```

This package is intended to be used alongside Rector. If you don't already have Rector in the project, add it as a dev dependency too:

```bash
composer require --dev rector/rector
```

## Usage

The easiest way to use this package is to import the prepared set into your project's `rector.php`:

```php
<?php

use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withPreparedSets(
        // NOTE: Do not enable the prepared typeDeclarations set (keep it `false`)
        typeDeclarations: false
    )
    // Instead import this package's set as replacement
    ->withSets([
        \Art4\RectorBcLibrary\Set::BC_TYPE_DECLARATION,
    ])
;
```

### Gradual (level-based) adoption

If you'd like to increase type coverage gradually [one level at a time](https://getrector.com/documentation/levels#content-one-level-at-a-time) (recommended), you can use the provided helper to apply a subset of rules for a given level. Do not use the `->withTypeCoverageLevel()` method. For example:

```php
<?php

use Rector\Config\RectorConfig;

return RectorConfig::configure()
    // NOTE: Do not use the withTypeCoverageLevel() method
    //->withTypeCoverageLevel(25)
    ->withRules(\Art4\RectorBcLibrary\Set::withTypeCoverageLevel(25))
;
```

Start with a low level and raise it iteratively as you gain confidence and run your tests.

### Classes marked with `@final`

By default only the `final` keyword makes a class final. A class that is only marked with the `@final` docblock tag can still be extended, so its signatures stay unchanged.

If the `@final` tag is part of your backward compatibility promise (whoever extends such a class does so at their own risk), enable this option in addition to the set:

```php
<?php

use Art4\RectorBcLibrary\Rector\BackwardCompatibleRector;
use Art4\RectorBcLibrary\Set;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withSets([Set::BC_TYPE_DECLARATION])
    ->withConfiguredRule(BackwardCompatibleRector::class, [
        BackwardCompatibleRector::TREAT_FINAL_ANNOTATION_AS_FINAL => true, // default: false
    ])
;
```

- The wrapped return type and parameter type rules then treat a `@final` class like a `final` class.
- Rector's own checks still look for the keyword, so some changes are left out in `@final` classes. For example, `protected` properties stay untyped.
- The option only has an effect together with the `BC_TYPE_DECLARATION` set, not with `Set::withTypeCoverageLevel()`.

## Motivation

When Rector adds or narrows type declarations automatically, it usually improves type safety — but it can also introduce breaking changes for downstream projects that extend or override your classes or methods.

This package wraps selected Rector rules and applies them more cautiously to reduce the risk of accidental API breakage for library consumers.

## Who should use this

- Library maintainers whose packages are consumed or extended by other projects ✅
- Projects where public API compatibility matters

If you are working on an application (not a library) or you control both upstream and downstream code, the standard Rector rules are often sufficient.

## How it works

- A single `BackwardCompatibleRector` replaces 30 individual wrapper classes. It is configured via a static rule-to-guard mapping before Rector runs.
- Each rule is assigned a guard strategy that inspects the code (final/private status, vendor-lock signals, and other heuristics) before applying a change.
- If the guard detects a potential risk to downstream compatibility, the change is skipped; otherwise it delegates to the original Rector rule.
- The set also tells Rector to skip the original rules it wraps, so no other set (e.g. `->withPhpSets(php81: true)`, which registers `ReturnNeverTypeRector`) can run them unguarded.
- Use the prepared set by importing `\Art4\RectorBcLibrary\Set::BC_TYPE_DECLARATION` (see Usage).

### Allowed changes in classes

Based on the [Symfony Backward Compatibility Promise](https://symfony.com/doc/current/contributing/code/bc.html) the Rectors only allows this changes in classes:

A "final class" is a class with the `final` keyword. A class that is only marked with the `@final` docblock tag counts as not-final, unless you enable the option for [classes marked with `@final`](#classes-marked-with-final).

#### Properties

| Type of Change allowed?               | final class          | not-final          |
| ------------------------------------- | -------------------- | ------------------ |
| Add type to a public property         | No, only as phpdoc   | No, only as phpdoc |
| Add type to a protected property      | Yes                  | No                 |
| Add type to a private property        | Yes                  | Yes                |

#### Public Methods

| Type of Change allowed?         | final class | final method | not-final           |
| ------------------------------- | ----------- | ------------ | ------------------- |
| Add type hint to an argument    | Yes         | Yes          | No                  |
| Remove type hint of an argument | Yes         | Yes          | No                  |
| Change argument type            | Yes         | Yes          | No                  |
| Add return type                 | Yes         | Yes          | No                  |
| Remove return type              | Yes         | Yes          | No, only for `void` |
| Change return type              | Yes         | Yes          | No                  |

#### Protected Methods

| Type of Change allowed?         | final class | final method | not-final           |
| ------------------------------- | ----------- | ------------ | ------------------- |
| Add type hint to an argument    | Yes         | Yes          | No                  |
| Remove type hint of an argument | Yes         | Yes          | No                  |
| Change argument type            | Yes         | Yes          | No                  |
| Add return type                 | Yes         | Yes          | No                  |
| Remove return type              | Yes         | Yes          | No, only for `void` |
| Change return type              | Yes         | Yes          | No                  |

#### Private Methods

| Type of Change allowed?         | final class | final method | not-final |
| ------------------------------- | ----------- | ------------ | --------- |
| Add type hint to an argument    | Yes         | Yes          | Yes       |
| Remove type hint of an argument | Yes         | Yes          | Yes       |
| Change argument type            | Yes         | Yes          | Yes       |
| Add return type                 | Yes         | Yes          | Yes       |
| Remove return type              | Yes         | Yes          | Yes       |
| Change return type              | Yes         | Yes          | Yes       |

## Benefits ✅

- Reduce the chance of unexpected breaking changes when modernizing code
- Keep most of Rector's automated improvements while protecting public APIs
- Low-friction: works with your current Rector setup

## License

This project is licensed under the GNU General Public License v3 or later (`GPL-3.0-or-later`). See the `LICENSE` file for details.

Be sure your project's license is compatible with the GNU GPL v3+ before using this package.

## Contributing

Thanks for considering contributing! The fastest way to help is:

1. Open an issue with a minimal reproducible example and the Rector version you used.
2. If possible, add a failing test or fixture that demonstrates the problem.
3. Run tests and static analysis locally: `composer test` and `composer run phpstan`.
4. Open a pull request with a clear description of the fix and why it's safe for library maintainers.

Contributions that include a test and a short explanation are especially appreciated — thanks! 🎉
