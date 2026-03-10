# Implementation Plan — php-datapack

## Architecture Overview

The library centers around a `Data` base class that DTOs extend. Reflection-based metadata
extraction reads constructor parameters, types, and attributes at runtime (with caching).
A hydration pipeline converts raw input (arrays, JSON) into typed DTO instances.
Serialization converts DTOs back to arrays/JSON.

## Critical Path

1. Contracts/Interfaces (foundation everything depends on)
2. Exceptions
3. Attributes (configuration mechanism)
4. Metadata extraction (reflection + caching)
5. Casts/Transformers (type coercion)
6. Hydration pipeline
7. Data base class (the public API)
8. Serialization
9. Collections
10. Validation adapter

## Implementation Tasks (ordered)

### Step 1: Contracts
- `TransformerInterface` — transform a value during hydration
- `CastInterface` — cast a raw value to a typed value
- `SerializerInterface` — custom serialization strategy
- `ValidatorInterface` — validate a Data instance

### Step 2: Exceptions
- `HydrationException` — thrown when hydration fails
- `ValidationException` — thrown when validation fails
- `CastException` — thrown when a cast fails

### Step 3: Attributes
- `#[CastWith(CasterClass)]` — specify a custom caster for a property
- `#[CastToDate]` — shorthand for DateTimeImmutable casting
- `#[Trim]` — trim whitespace from strings
- `#[Uppercase]` — convert string to uppercase
- `#[Lowercase]` — convert string to lowercase
- `#[Hidden]` — exclude from serialization
- `#[MapFrom(name)]` — map from a different key name during hydration
- `#[MapTo(name)]` — map to a different key name during serialization
- `#[Computed]` — mark as computed (excluded from hydration, included in serialization)
- `#[WithoutValidation]` — skip validation for this property

### Step 4: Built-in Casts
- `DateTimeCast` — cast string to DateTimeImmutable
- `EnumCast` — cast string/int to a backed enum
- `ArrayCast` — cast to typed arrays (collections of scalars)
- `DataCast` — cast associative array to a nested Data object

### Step 5: Metadata
- `PropertyMetadata` — holds reflected info about a single property
- `DataMetadata` — holds all property metadata for a Data class
- `MetadataCache` — static in-memory cache keyed by class name

### Step 6: Hydration Pipeline
- `HydrationPipeline` — orchestrates: resolve input → extract raw values → apply
  casts/transformers → construct DTO
- Handles: type coercion, nested DTOs, enums, nullable, defaults, collections

### Step 7: Data Base Class
- `Data::from(array|string|object)` — static factory, main entry point
- `Data::collection(array)` — create a DataCollection
- `toArray()` — serialize to associative array
- `toJson()` — serialize to JSON string
- `with(key, value)` — immutable copy with changed property

### Step 8: Serialization
- Process attributes (#[Hidden], #[MapTo], #[Computed])
- Nested DTO serialization (recursive toArray)
- Enum serialization (->value)
- DateTime serialization (->format)

### Step 9: DataCollection
- `DataCollection<T extends Data>` — typed collection class
- Implements `Countable`, `IteratorAggregate`, `JsonSerializable`
- Methods: `filter()`, `map()`, `first()`, `toArray()`, `toJson()`

### Step 10: Validation Adapter
- `ValidatorInterface` adapter
- `Data::validate()` — on-demand validation
- Optional validate-on-construction via class-level attribute

## Design Decisions
- **No code generation**: Pure reflection + caching approach
- **No PSR-7 dependency**: Accept arrays/JSON; PSR-7 integration is user-land
- **Static from()**: Follows spatie/laravel-data convention, familiar to PHP devs
- **In-memory cache only**: No file cache; reflection is fast enough with static cache
- **Immutable by default**: readonly properties, `with()` returns new instance
