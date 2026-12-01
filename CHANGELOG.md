# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased](https://gitlab.com/Art4/rector-bc-library/-/compare/1.5.0...main)

## [1.5.0 - 2026-12-01](https://gitlab.com/Art4/rector-bc-library/-/compare/1.4.2...1.5.0)

### Added

- Support Rector 2.9. Rector 2.9 removes ten rules that it deprecated before: seven of them are wrapped by this library (`ParamTypeByParentCallTypeRector`, `AddParamStringTypeFromSprintfUseRector`, `ParamTypeByMethodCallTypeRector`, `ObjectParamTypeByMethodCallTypeRector`, `ScalarParamTypeByMethodCallTypeRector`, `ArrayParamTypeByMethodCallTypeRector`, `StrictStringParamConcatRector`), three were passed through. The set keeps using them with the Rector versions that still ship them
- Add the option `BackwardCompatibleRector::TREAT_FINAL_ANNOTATION_AS_FINAL` (default `false`): with `->withConfiguredRule()` the wrapped return type and parameter type rules treat classes with the `@final` docblock tag like `final` classes. `protected` properties stay untyped, because Rector types them only in classes with the `final` keyword ([#14](https://gitlab.com/Art4/rector-bc-library/-/work_items/14))
- Run the PHPUnit suite on PHP 8.6 in CI. The `php:8.6-cli` image lacks the `mbstring` extension PHPUnit needs, so the job installs it
- Full PHPUnit suite passes against every published Rector release admitted by `>=2.6.7, <2.10` (2.6.7, 2.7.0, 2.8.0–2.8.5, 2.9.0–2.9.2), run on PHP 8.3 on 2026-12-01. The next audit only needs to cover releases published after 2.9.2.

### Changed

- Support Rector `>=2.6.7, <2.10` (was `>=2.5.8, <2.9`): drops Rector 2.5 and 2.6.0–2.6.6. These releases fail on every processed file with `Call to undefined method FuncCall::isPartialFunctionApplication()` when the newest PHPStan is installed, because they do not require a PHPStan version that is compatible. They only run with PHPStan pinned to 2.3.4. The CI lower bound job now tests 2.6.7

### Fixed

- Treat a class as final only if it has the `final` keyword: a class that is only marked with the `@final` docblock tag got return and parameter types, which breaks its subclasses ([#12](https://gitlab.com/Art4/rector-bc-library/-/work_items/12)). Projects with such classes now see fewer changes, unless they enable the new option (see Added)
- Respect the minimum PHP version of the wrapped rules: the wrapper ran the original rules without Rector's version filter, so a project with a lower target PHP version got types that are invalid there, e.g. `: never` (PHP 8.1) with target 7.4 ([#13](https://gitlab.com/Art4/rector-bc-library/-/work_items/13)). The wrapper itself now reports `PHP_70` instead of `PHP_74` as its minimum version, so for target versions 7.0 to 7.3 the wrapped rules that are valid there run now
- Register the skipped original rules as well: Rector no longer reports them as "skipped rules are never registered" and `rector validate-config` no longer fails because of this set ([#10](https://gitlab.com/Art4/rector-bc-library/-/work_items/10)). The skip keeps the originals inert, the output of a run is unchanged

## [1.4.2 - 2026-11-08](https://gitlab.com/Art4/rector-bc-library/-/compare/1.4.1...1.4.2)

### Added

- Add a test that the set never contains a rule outside Rector's `TypeDeclarationLevel::RULES` of the installed version
- Full PHPUnit suite passes against every published Rector patch release admitted by `>=2.5.8, <2.9` (2.5.8, 2.5.9, 2.6.0–2.6.7, 2.7.0, 2.8.0–2.8.4), run on PHP 8.3 on 2026-11-08. The next audit only needs to cover patches published after 2.8.4.

### Fixed

- Do not add rules that Rector's type declaration level does not contain: with Rector 2.5.8–2.6.4 the set also ran `BinaryOpNullableToInstanceofRector` and `WhileNullableToInstanceofRector` (part of Rector's `instanceof` set there, of the type declaration level only since 2.6.5)
- Do not skip deprecated original rules any more: Rector 2.8 printed a `Skipped rule "…" is deprecated` warning for each of the seven deprecated rules. Rector still reports the remaining skipped, never registered wrapped rules in one warning, which cannot be avoided as long as the wrapper replaces the originals
- Restore the AST in a `finally` block when an original Rector rule throws: the temporary sentinel types of the guards could stay in the AST of the file ([#4](https://gitlab.com/Art4/rector-bc-library/-/work_items/4))

## [1.4.1 - 2026-10-27](https://gitlab.com/Art4/rector-bc-library/-/compare/1.4.0...1.4.1)

### Fixed

- **Important:** the set now skips the original rules it wraps (`$rectorConfig->skip()`). Before, another Rector set registering such a rule bypassed the guard, e.g. `->withPhpSets(php81: true)` added `: never` to public methods of traits and non-final classes via `ReturnNeverTypeRector` ([#8](https://gitlab.com/Art4/rector-bc-library/-/work_items/8))

## [1.4.0 - 2026-10-26](https://gitlab.com/Art4/rector-bc-library/-/compare/1.3.0...1.4.0)

### Added

- Add support for Rector 2.8, in addition to the already supported versions (>= 2.5.8): `AddVoidReturnTypeWhereNoReturnRector` (moved to the `ClassLike` namespace and node type) and `ReturnTypeFromMockObjectRector` (moved to `Class_`) are registered under both their old and new class names
- Add explicit CI testing for Rector 2.8

### Fixed

- **Important:** with Rector 2.8, `AddVoidReturnTypeWhereNoReturnRector` visits whole classes instead of single methods, which bypassed the return type guard and added `: void` to public methods of non-final classes. The guard now protects the methods it would skip for class-level rules, too.

### Changed

- Limit supported Rector versions to `>=2.5.8, <2.9` (was `>=2.5.8, <2.8`)
- Rector 2.8 deprecates `ParamTypeByParentCallTypeRector`, `AddParamStringTypeFromSprintfUseRector`, `ParamTypeByMethodCallTypeRector`, `ObjectParamTypeByMethodCallTypeRector`, `ScalarParamTypeByMethodCallTypeRector`, `ArrayParamTypeByMethodCallTypeRector` and `StrictStringParamConcatRector`; they are skipped there, as before for other deprecated rules. No effect on Rector 2.5.8–2.7.
- Known limitation: on Rector 2.8, `AddVoidReturnTypeWhereNoReturnRector` is not applied to traits and enums, because the wrapper only visits classes

## [1.3.0 - 2026-10-18](https://gitlab.com/Art4/rector-bc-library/-/compare/1.2.0...1.3.0)

### Added

- Add wrapper for `BoolReturnTypeFromBooleanConstAndStrictReturnsRector` (new in Rector 2.7's `TypeDeclarationLevel::RULES`) with the return-type guard — unwrapped, it adds `: bool` to public methods of non-final classes
- Add explicit CI testing for Rector 2.7
- Add a CI code style check (`cs:check`)
- Add CI static analysis against the lowest supported Rector version (2.5.8), so references to rules missing from older Rector releases (as happened with the Rector 2.7-only rule) are caught

### Changed

- `Set::getTypeDeclarationRules()` (and thus the `BC_TYPE_DECLARATION` set) no longer registers rules that are deprecated in the installed Rector version. Prepares for the upcoming Rector 2.8: its development branch deprecates `EmptyOnNullableObjectToInstanceOfRector` and `WhileNullableToInstanceofRector` and would otherwise print a deprecation warning on every `rector process` run. No effect on Rector 2.5.8–2.7.
- Limit supported Rector versions to `>=2.5.8, <2.8` (was `>=2.5.8, <2.7`) — adds Rector 2.7 support

### Removed

- Remove the unreachable Rector 2.3/2.4 fallback from `Set::withTypeCoverageLevel()`. It could only trigger on Rector versions that are no longer supported, and it ignored the requested level and returned every rule.

## [1.2.0 - 2026-09-09](https://gitlab.com/Art4/rector-bc-library/-/compare/1.1.0...1.2.0)

### Fixed

- **Important:** `Set::getTypeDeclarationRules()`'s allowlist is now filtered to rules that actually exist in the installed Rector version. Previously, an allowlisted rule not yet present in an older Rector release was passed straight to `RectorConfig::rules()` unchecked and crashed `rector process` outright for any consumer on that version — unlike the guard-map path, which already resolves rules defensively. This was a real, previously-undetected bug affecting real usage, not just our own test suite.
- Add an end-to-end test that loads `config/set/bc-type-declaration.php` against a real `RectorConfig` and asserts it doesn't throw — this is what should have caught the bug above; our existing tests only ever configured one rule at a time and never exercised the actual shipped config file.
- **Correct previously-overstated Rector version support (retroactively affects 1.1.0 too, see README):** Rector 2.3.0–2.4.6 and 2.5.0–2.5.7 hit a bug in Rector's own parser bootstrap (`PHPStanContainerMemento` reflecting into a private property removed from `PHPStan\Parser\RichParser`) that crashes `rector process` outright. This is a bug in Rector itself, confirmed via a stack trace entirely inside `vendor/rector/rector`, reproducible even pinning PHPStan to the exact floor version those Rector releases declare — not something this library can guard against. Verified with both this library's test suite and actual `rector process` runs across every released patch from 2.3.0 through 2.6.6. Rector 2.3.3 is an isolated, narrow exception that happens to work despite sitting in the broken range, but is inconsistent across PHP versions and too fragile to officially support.

### Added

- Add `BinaryOpNullableToInstanceofRector` and `WhileNullableToInstanceofRector` to the reviewed-safe allowlist (new in Rector 2.6's `TypeDeclarationLevel::RULES` — the rule classes already existed in 2.5.9's vendor tree but weren't registered in `TypeDeclarationLevel::RULES` until 2.6.0; both only rewrite `&&`/`||`/`while` conditions to `instanceof` checks, no class-member signature is touched)
- Add explicit CI testing for Rector 2.6
- Add manual, on-demand `rector-version-audit` CI job to exhaustively test every patch version of a given Rector minor line before widening `composer.json`'s upper bound to admit it

### Changed

- Limit supported Rector versions to `>=2.5.8, <2.7` (was `>=2.3, <2.6`) — adds Rector 2.6 support, drops Rector 2.3/2.4 and Rector 2.5.0–2.5.7 support (see Fixed above)

## [1.1.0 - 2026-07-25](https://gitlab.com/Art4/rector-bc-library/-/compare/1.0.0...1.1.0)

### Added

- Add AGENTS.md with comprehensive guide for AI coding assistants
- Add wrappers for `ObjectParamTypeByMethodCallTypeRector`, `ScalarParamTypeByMethodCallTypeRector`, `ArrayParamTypeByMethodCallTypeRector` (split from `ParamTypeByMethodCallTypeRector` in Rector 2.5)
- Add explicit CI testing for Rector 2.4 and 2.5

### Changed

- **Consolidate 30 wrapper rectors into single `BackwardCompatibleRector`** — replaces all individual `BackwardCompatible*` classes with one configurable rector using static container + rule configuration map. Test directories reduced from 30 to 3 (grouped by guard strategy).
- Minimum Rector version bumped from `^2.2` to `^2.3` (Rector 2.2 has a fatal DI container bug and was never usable with this library)
- Limit supported Rector versions to `>=2.3, <2.6`
- Make `SetTest` version-agnostic (dynamic count + class existence checks instead of hardcoded rule snapshot)
- Update CI to drop 2.2.* test matrix

### Fixed

- Skip deprecated rectors (implementing `DeprecatedInterface`) that throw in `refactor()` — prevents crash on `StrictStringParamConcatRector` in Rector >= 2.5

### Removed

- Remove `StrictStringParamConcatRector` from guard map (no longer in `TypeDeclarationLevel::RULES`)

## [1.0.0 - 2025-12-31](https://gitlab.com/Art4/rector-bc-library/-/compare/09fcc212fd6948ce5be37b563eb99f51d2bb321b...1.0.0)

### Added

- Add backward compatible replacment for type declaration set of Rector 2.2 and 2.3.
