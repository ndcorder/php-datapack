# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

## [0.1.0] - 2026-03-10

### Added

- `Data` base class with `from()`, `toArray()`, `toJson()`, `with()`, `collection()`, `validate()`, and `validateOrFail()` methods
- Hydration from arrays, JSON strings, stdClass objects, and PSR-7-compatible request objects
- Automatic nested DTO hydration and backed enum casting
- Scalar type coercion (string → int/float/bool)
- Attribute-based property configuration:
  - `#[CastToDate]` — cast strings to `DateTimeImmutable`
  - `#[CastWith(CasterClass)]` — custom caster per property
  - `#[Trim]`, `#[Uppercase]`, `#[Lowercase]` — string transformers
  - `#[Hidden]` — exclude from serialization output
  - `#[Computed]` — exclude from hydration input
  - `#[MapFrom('key')]` / `#[MapTo('key')]` — rename keys between input/output
  - `#[WithoutValidation]` — skip validation for a property
- `CastInterface` for building custom casters
- `ValidatorInterface` adapter for bring-your-own validation
- `DataCollection` — typed, iterable, countable collection with `filter()`, `map()`, `first()`, `toArray()`, `toJson()`
- Reflection-based metadata extraction with static in-memory caching
- Immutable `with()` method for creating modified copies
- `HydrationException`, `ValidationException`, and `CastException` with descriptive messages
- PHPStan level 8, PER-CS 2.0 code style, Pest test suite (59 tests)
- GitHub Actions CI for PHP 8.2 / 8.3 / 8.4
