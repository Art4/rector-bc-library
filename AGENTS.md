# Repository Guide for AI Coding Assistants

## Project Overview

**art4/rector-bc-library** — a PHP library that wraps 35 of Rector's type-declaration rules to make them backward-compatible safe for library maintainers. Instead of blindly adding/narrowing types, each wrapped rule consults a **Guard** that checks whether the change would break downstream consumers that extend or call the modified class. Another 42 type-declaration rules are reviewed as already BC-safe and pass through unwrapped (see `Set::getTypeDeclarationRules()`).

- **PHP:** `^7.4 || ^8.0`
- **Runtime dependency:** `rector/rector >=2.6.7, <2.10`
- **Dev tools:** PHPUnit, PHPStan (level 10), PHP-CS-Fixer

---

## Directory Structure

```
src/
├── Guard/                        # BC heuristics (decide if a change is safe)
│   ├── BackwardCompatibleClassMethodReturnTypeOverrideGuard.php
│   ├── BackwardCompatibleParameterTypeOverrideGuard.php
│   └── BackwardCompatiblePropertyTypeOverrideGuard.php
├── Rector/
│   └── BackwardCompatibleRector.php  # Single configurable wrapper (replaces 30 classes)
├── Set.php                       # Public API: rule mapping, level helper, set constant
config/set/
└── bc-type-declaration.php       # Rector set config (consumers import this)
tests/
├── SetTest.php                   # Verifies pass-through rule list, guard map, level logic
└── Rector/                       # one directory per guard strategy
    ├── BackwardCompatibleRectorReturnType/
    ├── BackwardCompatibleRectorParamType/
    ├── BackwardCompatibleRectorParamTypeOnClass/
    └── BackwardCompatibleRectorPropertyType/
        ├── <GuardStrategy>Test.php       # covers one representative original Rector
        ├── config/configured_rule.php
        ├── Fixture/*.php.inc
        └── <OriginalRectorClassName>/    # one such unit per additional original Rector covered
            ├── <OriginalRectorClassName>Test.php
            ├── config/configured_rule.php
            └── Fixture/*.php.inc
```

---

## Core Architecture: Single BackwardCompatibleRector + Static Config

Instead of 30 separate wrapper classes (old design), a single `BackwardCompatibleRector` is configured via static methods before Rector runs:

```php
BackwardCompatibleRector::setContainer($rectorConfig);
BackwardCompatibleRector::addRuleConfiguration(
    AddVoidReturnTypeWhereNoReturnRector::class,
    BackwardCompatibleRector::GUARD_RETURN_TYPE
);
$rectorConfig->rule(BackwardCompatibleRector::class);
```

The config in `config/set/bc-type-declaration.php` iterates `Set::getRuleGuardMap()` to register all 35 rule→guard mappings at once.

At runtime, `BackwardCompatibleRector::refactor()` iterates all configured rules, delegates matching nodes to the correct guard strategy, and returns the first non-null result.

`config/set/bc-type-declaration.php` also calls `$rectorConfig->skip()` with every original class from `Set::getRuleGuardMap()` (filtered by `class_exists()`). The wrapper runs the originals itself, bypassing the rule registry, so this only stops other sets (e.g. `withPhpSets(php81: true)` registering `ReturnNeverTypeRector`) from running them unguarded. Test: `ReturnNeverTypeRectorWithPhpSet`. The set registers the same originals with `$rectorConfig->rules()` as well: Rector reports a skipped rule that is never registered and `rector validate-config` exits non-zero then (#10). The skip keeps the registered originals inert. Test: `BcTypeDeclarationSetConfigTest::testEverySkippedOriginalRuleIsRegistered`.

**Minimum PHP version (#13):** Rector runs a rule that implements `MinPhpVersionInterface` only if the target PHP version is high enough (`PhpVersionedFilter` in `RectorRegistry`). The wrapper calls the originals itself, so `BackwardCompatibleRector::isOriginalActive()` asks the same `PhpVersionedFilter` (taken from the container, so each Rector version applies its own logic) once per original class and remembers the answer in the wrapper instance. The wrapper's own `provideMinPhpVersion()` is `PHP_70`, the lowest minimum of the wrapped rules: a higher value makes Rector drop the whole wrapper for a lower target version. Rector's PHPUnit runs assume `PHP_10`, a test that depends on the target version sets `$rectorConfig->phpVersion()` explicitly and resets it afterwards. Tests: `ReturnNeverTypeRectorTargetPhp74` / `ReturnNeverTypeRectorTargetPhp81` (fixtures) and `BackwardCompatibleRectorMinPhpVersionTest` (every guard-map rule with a minimum version).

### Two Guard Strategies

#### Strategy A: Early Return (GUARD_RETURN_TYPE)

Used for return-type changes. The guard checks **before** the original Rector runs.

```
refactor(node):
    if guard.shouldSkipClassMethod(node) → return null (skip)
    return originalRector.refactor(node)
```

**Guard:** `BackwardCompatibleClassMethodReturnTypeOverrideGuard`
- Wraps Rector's built-in `ClassMethodReturnTypeOverrideGuard`, adds Symfony BC checks
- Skips if: method is NOT final, NOT private, AND class is NOT final (decided by `MethodOverrideSafety::isSafeToModify()`, shared with the parameter guard; the property guard uses its own rule)

**Class-level return rules (Rector >= 2.8):** some return-type rules visit the whole `ClassLike` instead of single `ClassMethod` nodes (`AddVoidReturnTypeWhereNoReturnRector`). For such nodes the guard cannot just return early, so `BackwardCompatibleRector` protects the skipped methods with a sentinel return type (`__SKIP_ADDING_RETURN_TYPE__`) before running the original rule and restores them afterwards (Strategy B pattern). Only `Class_` nodes are visited: the wrapper does not register `Trait_` / `Enum_`.

#### Strategy B: Protect + Restore (GUARD_PARAM_TYPE / GUARD_PROPERTY_TYPE)

Used for parameter-type and property-type changes. The guard temporarily **protects** untyped members by setting a sentinel type, runs the original Rector (which skips members it thinks are already typed), then **restores** the original state.

```
refactor(node):
    guard.protect(node)          # set sentinel type on untyped members
    result = originalRector.refactor(node)
    guard.unprotect(node)        # restore null on sentinel members
    return result
```

**Guards:**
- `BackwardCompatibleParameterTypeOverrideGuard` — sentinel: `__SKIP_ADDING_PARAMETER_TYPE__`
- `BackwardCompatiblePropertyTypeOverrideGuard` — sentinel: `__SKIP_ADDING_PROPERTY_TYPE__`

GUARD_PARAM_TYPE_ON_CLASS wraps the protect/restore around `Class_` nodes and iterates the class methods.

### Warning: Sentinel Pattern

The protect/restore strategy mutates the AST temporarily. Every `protect()` runs inside a `try` block whose `finally` calls `unprotect()`, so an exception of the original rule leaves no sentinel type behind. Test: `BackwardCompatibleRectorExceptionSafetyTest`.

---

## BC Compatibility Rules

These rules (from README, Symfony BC Promise) determine what changes are safe.

"final" means the `final` keyword: a class with only the `@final` docblock tag can still be extended (#12). The return type and parameter guards decide through `MethodOverrideSafety::isClassFinal()`: `ClassReflection::isFinalByKeyword()` by default, `ClassReflection::isFinal()` (also `true` for the tag) if the consumer enables `BackwardCompatibleRector::TREAT_FINAL_ANNOTATION_AS_FINAL` (#14). PHPStan reports anonymous classes as final by keyword.

The property guard always reads the keyword from the `Class_` node: Rector's own `PropertyTypeChangeGuard` types a `protected` property only in a class with the keyword, so the option cannot change anything there.

The wrapper keeps the option and passes it to the guards as an argument, because the container shares the guard instances between wrapper instances. State in a guard would leak from one configuration into the next (visible in the test suite).

### Properties

| Change                        | final class | not-final |
|-------------------------------|-------------|-----------|
| Add type to public property   | phpdoc only | phpdoc only |
| Add type to protected property| Yes         | No        |
| Add type to private property  | Yes         | Yes       |

### Public / Protected Methods

| Change                        | final class | final method | not-final |
|-------------------------------|-------------|--------------|-----------|
| Add/Remove/Change param type  | Yes         | Yes          | No        |
| Add return type               | Yes         | Yes          | No        |
| Remove return type            | Yes         | Yes          | void only |
| Change return type            | Yes         | Yes          | No        |

### Private Methods

All changes are always allowed.

---

## How to Wrap a New Original Rector

### 1. Determine which Guard to use

| If the rule changes...            | Use Guard                                      | Strategy      |
|----------------------------------|------------------------------------------------|---------------|
| Return type of a class method    | `GUARD_RETURN_TYPE`                            | Early return  |
| Parameter type of a method       | `GUARD_PARAM_TYPE`                             | Protect/restore |
| Parameter type (on Class_ node)  | `GUARD_PARAM_TYPE_ON_CLASS`                    | Protect/restore |
| Property type                    | `GUARD_PROPERTY_TYPE`                          | Protect/restore |

### 2. Add entry to `Set::getRuleGuardMap()` in `src/Set.php`

```php
\Rector\TypeDeclaration\Rector\<Group>\<OriginalRector>::class
    => BackwardCompatibleRector::GUARD_<STRATEGY>,
```

The set config (`config/set/bc-type-declaration.php`) consumes this map automatically — no config change needed.

### 3. Keep the set within `TypeDeclarationLevel::RULES`

The set replaces Rector's type declaration level and adds nothing beyond it. `Set::getTypeDeclarationRules()` keeps an allowlist rule only if the installed Rector lists it in `TypeDeclarationLevel::RULES` (`BinaryOpNullableToInstanceofRector` and `WhileNullableToInstanceofRector` sat in Rector's `instanceof` set until 2.6.5). `SetTest::testSetContainsNoRulesOutsideTypeDeclarationLevel` fails on every supported Rector version for a non-deprecated rule of the guard map or allowlist outside that level; a moved rule (Rector 2.8) resolves through its class alias.

If the original rule is in `TypeDeclarationLevel::RULES`, nothing else to update — `tests/SetTest.php` derives every count it checks (allowlist/guard-map coverage, level sizing) dynamically from `Set::getTypeDeclarationRules()` and `Set::getRuleGuardMap()`, so it stays green without a manual count bump.

### 4. Add fixture tests

Add a new subdirectory named after the original Rector class under the matching guard-strategy directory:

```
tests/Rector/BackwardCompatibleRector<GuardStrategy>/<OriginalRectorClassName>/
├── <OriginalRectorClassName>Test.php
├── config/configured_rule.php
└── Fixture/
    ├── add_<case>.php.inc
    └── skip_<case>.php.inc
```

### Config for a test

```php
// config/configured_rule.php
BackwardCompatibleRector::clearRuleConfigurations();
BackwardCompatibleRector::clearContainer();

return static function (RectorConfig $rectorConfig): void {
    BackwardCompatibleRector::setContainer($rectorConfig);
    BackwardCompatibleRector::addRuleConfiguration(
        OriginalRector::class,
        BackwardCompatibleRector::GUARD_<STRATEGY>
    );
    $rectorConfig->rule(BackwardCompatibleRector::class);
    $rectorConfig->skip([OriginalRector::class]);
};
```

---

## Test Conventions

### Directory structure per guard strategy

Each guard-strategy directory holds one self-contained test unit at its root (Test class + `config/configured_rule.php` + `Fixture/`) covering one representative original Rector, plus one such unit per additional original Rector in a subdirectory named after that Rector's class:

```
tests/Rector/BackwardCompatibleRector<GuardStrategy>/
├── BackwardCompatibleRector<GuardStrategy>Test.php   # representative original Rector
├── config/configured_rule.php
├── Fixture/
│   ├── add_<case>.php.inc
│   └── skip_<case>.php.inc
└── <OriginalRectorClassName>/                        # additional original Rector, same guard
    ├── <OriginalRectorClassName>Test.php
    ├── config/configured_rule.php
    └── Fixture/
        ├── add_<case>.php.inc
        └── skip_<case>.php.inc
```

Options of the wrapper have their own unit at the same level, e.g. `tests/Rector/BackwardCompatibleRectorTreatFinalAnnotation/` (configured with `ruleWithConfiguration()`).

PHPStan keeps the first reflection it sees for a class or function name, across fixtures and test classes, so a shared name makes a test depend on the execution order. Every fixture declares its own namespace: the namespace of its directory plus the file name in CamelCase, e.g. `…\Fixture\SkipProtectedProperty` for `skip_protected_property.php.inc`. `FixtureClassNamesTest` fails on a name declared by two fixtures.

### Test class pattern

The test class name always matches its directory: `BackwardCompatibleRector<Strategy>Test` at a guard-strategy root, `<OriginalRectorClassName>Test` inside a per-rule subdirectory. Both follow the same body:

```php
final class <TestClassName> extends AbstractRectorTestCase
{
    /** @dataProvider provideCases */
    #[DataProvider('provideCases')]
    public function test(string $filePath): void
    {
        $this->doTestFile($filePath);
    }

    public static function provideCases(): Iterator
    {
        return self::yieldFilesFromDirectory(__DIR__ . '/Fixture');
    }

    public function provideConfigFilePath(): string
    {
        return __DIR__ . '/config/configured_rule.php';
    }
}
```

### Rules missing or deprecated in some Rector versions

If the original Rector does not exist in every supported Rector version (added later, or removed like ten deprecated rules in 2.9), or is deprecated in some (`DeprecatedInterface` — `BackwardCompatibleRector` then skips it, so `add_*` fixtures would fail), skip in `test()` with `self::markTestSkipped()` and guard the rule registration in `config/configured_rule.php` with `class_exists()`. Never return an empty iterator from the data provider instead: PHPUnit 12 treats an empty data set as an error.

Reference such a rule as a string literal, not via `::class`: in `Set::getRuleGuardMap()` (the map carries a `@var array<class-string<RectorInterface>, string>`) and in the test config (narrowed with `is_a($rule, RectorInterface::class, true)`). PHPStan reports `::class` of a class missing from the installed Rector as an error, and CI runs PHPStan against the lowest supported Rector too. See `BoolReturnTypeFromBooleanConstAndStrictReturnsRector` (Rector >= 2.7) for an example.

A rule that was **moved to another namespace** (`AddVoidReturnTypeWhereNoReturnRector` and `ReturnTypeFromMockObjectRector` in Rector 2.8) is registered under both names; only the one that exists in the installed Rector is used. Loop over both names in the test config, see `tests/Rector/BackwardCompatibleRectorReturnType/AddVoidReturnTypeWhereNoReturnRector/config/configured_rule.php`.

### Fixture naming conventions

- `add_*.php.inc` — files where the wrapper SHOULD apply the change
- `skip_*.php.inc` — files where the guard SHOULD block the change

A fixture is a before/after pair separated by `-----`:

```php
<?php
// Before: untyped public method in non-final class
namespace Art4\RectorBcLibrary\Tests\Rector\<Directory>\Fixture\SkipNonFinalClass;

class SomeClass
{
    public function getData()
    {
        return $this->getNumber();
    }
}
-----
<?php
// After: unchanged (guard skipped it) — for skip_ fixtures, after = before
```

For `add_*` fixtures, the after section shows the expected modified code.

---

## Commands

| Command                | What it runs                                      |
|------------------------|---------------------------------------------------|
| `composer test`        | phpunit + phpstan + cs:check                      |
| `composer phpunit`     | PHPUnit with phpunit.xml.dist                     |
| `composer phpstan`     | PHPStan level 10 (512MB memory)                   |
| `composer cs`          | Fix code style (PHP-CS-Fixer)                     |
| `composer cs:check`    | Dry-run style check                               |
| `composer coverage`    | Generate coverage (requires Xdebug)               |

**PHPStan:** Level 10, `treatPhpDocTypesAsCertain: false`, scans `src/` and `tests/`, includes phpstan-phpunit extension.

Run a single test file or case directly (composer scripts don't take extra args):

```bash
vendor/bin/phpunit tests/SetTest.php
vendor/bin/phpunit --filter testGetTypeDeclarationRulesReturnsExplicitAllowlist
vendor/bin/phpunit tests/Rector/BackwardCompatibleRectorParamType/AddParamTypeFromPropertyTypeRector
```

**Test order:** `phpunit.xml.dist` runs the tests in random order, locally and in CI. PHPUnit prints the seed at the start of a run; reproduce a failure with `vendor/bin/phpunit --random-order-seed=<seed>`. A failure that only some seeds show is a dependency between tests (shared class name, static or container state): fix the dependency.

---

## CI Pipeline (.gitlab-ci.yml)

| Job                 | PHP Versions | Rector Versions                      | What it runs                                   |
|---------------------|--------------|--------------------------------------|------------------------------------------------|
| phpstan-tests       | 7.4, 8.0     | 2.6.7, >=2.6.7, <2.10                | PHPStan                                        |
| cs-check            | 8.3          | >=2.6.7, <2.10                       | PHP-CS-Fixer (dry-run)                         |
| phpunit-tests       | 7.4, 8.0–8.6 | >=2.6.7, <2.10                       | PHPUnit                                        |
| rector-tests        | 8.0          | 2.6.*, 2.7.*, 2.8.*, 2.9.*, dev-main | PHPUnit (Rector compat)                        |
| rector-tests-legacy | 7.4, 8.0     | 2.3.*, 2.4.*, 2.5.0                  | PHPUnit (Rector compat), `allow_failure: true` |
| phpunit-coverage    | 8.2          | >=2.6.7, <2.10                       | PHPUnit + Xdebug                               |

`rector-tests-legacy` is expected to fail: Rector <=2.4's own test-harness reflection code (`PHPStanContainerMemento`) assumes a private `$container` property on `PHPStan\Parser\RichParser` that no longer exists in any currently-installable PHPStan release — a bug entirely inside `vendor/rector/rector`, fixed upstream in Rector 2.5. It's kept in the pipeline for visibility but non-blocking since it can't be fixed from this repo.

---

## Supported Rector Versions

Every `rector/rector` version that `composer.json` admits must have been tested at least once — patch releases included. Never claim support for a version nobody ran the suite against: that is how 2.3–2.5.7 ended up wrongly marked supported before 1.2.0.

- **Widening the upper bound** to admit a new minor line: run the suite against every published patch of that line (manual `rector-version-audit` job, or locally via Docker) before merging. A green `rector-tests: [x.y.*]` job only proves the latest patch.
- **Patches released into an already-admitted line** are covered by the constraint automatically, but untested. Before each release, test every patch published since the last full check.
- Record which versions were tested (MR description or CHANGELOG), so the next check knows where to pick up.
- **Consumer warnings:** run `rector process --dry-run` with a consumer config (`->withSets([\Art4\RectorBcLibrary\Set::BC_TYPE_DECLARATION])`) against the lowest and the newest version. The set must cause no warning, in particular not "skipped rules are never registered" (#10). Also run `rector validate-config` on the newest version and expect exit 0.

---

## Code Style

Configured in `.php-cs-fixer.dist.php`:
- `@auto`, `@auto:risky`, `@PhpCsFixer:risky` rule sets
- `no_unused_imports` and `ordered_imports` enforced
- `php_unit_data_provider_return_type` disabled (PHP 7.4 compat)

---

## Key Details for Agents

- **`Set.php` is the public API.** It exports `BC_TYPE_DECLARATION` constant, `getTypeDeclarationRules()`, `getRuleGuardMap()`, and `withTypeCoverageLevel()`.
- **Rule mapping is in `Set::getRuleGuardMap()`.** 35 original rules are mapped to 4 guard strategies. 42 rules pass through unchanged via `Set::getTypeDeclarationRules()`.
- **Single rector class.** `BackwardCompatibleRector` uses a static container + static rule configs. Add new rules to the guard map, not as new classes.
- **Prefer adding/adjusting guards over changing rector logic.** The guards encapsulate the actual BC heuristics.
- **Always check `isFinal()` / `isPrivate()` / `isFinal() on class`** — these are the core BC checks.
- **PHP 8.0+ compatible.** Uses `#[DataProvider]` attribute (with `@dataProvider` fallback for PHP 8.0 + PHPUnit 9).
- **All classes are `final`.**
- **Static container pattern.** `setContainer()` and `addRuleConfiguration()` must be called before the rector runs. Clear state between tests with `clearContainer()` and `clearRuleConfigurations()`.

---

## Quick Contribution Checklist

1. Run `vendor/bin/phpunit`, `vendor/bin/phpstan` and `vendor/bin/php-cs-fixer` (what `composer test` and `composer cs` call) in Docker, as your own user so `vendor/` never becomes root-owned: `docker run --rm -u $(id -u):$(id -g) -v "$(pwd):/app" -w /app php:8.3-cli php vendor/bin/phpunit`.
2. Add entry to `Set::getRuleGuardMap()` in `src/Set.php`.
3. Add fixture tests in the appropriate `tests/Rector/BackwardCompatibleRector*` directory.
4. Update `README.md` only if usage or supported levels change.
5. Update `CHANGELOG.md` with notable additions/changes.

---

## Releasing

Releases are developer-initiated: prepare up to the MR, and run merge and tag only after the developer's explicit approval of that step. See `docs/agents/releasing.md`.
