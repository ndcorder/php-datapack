# php-datapack — Project Specification

**12. php-datapack**

*Framework-agnostic DTOs with hydration, validation, and serialization
for PHP 8.2+.*

  --------------------- -------------------------------------------------
  **Language**          PHP 8.2+

  **Distribution**      Packagist (composer require yourvendor/datapack)

  **Build Time**        10--14 days

  **License**           MIT

  **Category**          Data Transfer / PHP
  --------------------- -------------------------------------------------

**Problem**

Spatie's laravel-data has 5M+ downloads but is tightly coupled to
Laravel. Developers using Symfony, Slim, or no framework at all lack an
equivalent that fully leverages readonly classes, constructor promotion,
and native enums for the complete DTO lifecycle: hydration from
arrays/JSON, validation, transformation, and serialization.

**Solution**

A framework-agnostic DTO library that handles the full data lifecycle:
create DTOs from arrays, JSON, or request objects; validate them;
transform values during hydration and serialization; and serialize to
arrays, JSON, or custom formats. Uses PHP 8.2+ features (readonly,
enums, intersection types) throughout.

**Core Features**

- **Hydration:** Create DTOs from associative arrays, JSON strings,
  PSR-7 request objects, or named arguments. Handles nested DTOs,
  collections, and enums automatically.

- **Validation integration:** Optional integration with
  php-data-guardian or any validator implementing a simple
  ValidatorInterface. Validates on construction or on-demand.

- **Transformers:** Attribute-based transformers (#[CastToDate],
  #[Trim], #[Uppercase]) applied during hydration. Custom
  transformers via a simple interface.

- **Serialization:** toArray(), toJson(), and custom serializers.
  Supports hidden fields, computed fields, and conditional includes.

- **Collection support:** Typed DataCollection class for working with
  lists of DTOs: filtering, mapping, pagination metadata.

- **Readonly by default:** All generated DTOs use readonly properties.
  Mutation requires explicit withProperty() immutable copy methods.

**Technical Architecture**

Reflection-based metadata extraction (cached) reads constructor
parameters, their types, and attributes. A HydrationPipeline applies
type coercion, transformers, nested hydration, and optional validation
in order. Serialization uses a mirrored pipeline in reverse. No magic
methods, no code generation --- just reflection and caching. PSR-11
container support for injecting dependencies into custom transformers.

**CLI / API Surface**

> // Define a DTO
>
> class UserData extends Data {
>
> public function \_\_construct(
>
> public readonly string $name,
>
> #[CastToDate] public readonly DateTimeImmutable $birthDate,
>
> public readonly Role $role, // native enum
>
> public readonly AddressData $address, // nested DTO
>
> ) {}
>
> }
>
> $user = UserData::from($requestArray);
>
> $json = $user->toJson();

**Key Dependencies**

- None required. Optional: psr/http-message, any PSR-11 container.

**Scope Boundaries**

**In scope:** DTO hydration, transformation, validation (via adapter),
serialization. Nested DTOs, collections, enums. PSR-7/PSR-11
integration.

**Out of scope:** ORM functionality, database queries, form generation,
API routing. Not a replacement for Eloquent or Doctrine entities.

**Success Criteria**

- Hydrates and serializes 10K DTOs in under 100ms

- Works with Laravel, Symfony, Slim, and vanilla PHP

- API surface is smaller than laravel-data while covering core use cases