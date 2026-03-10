# php-datapack — Project Conventions

## Code Style
- PHP 8.2+ with strict types (`declare(strict_types=1)`)
- PER-CS 2.0 coding standard (enforced via php-cs-fixer)
- Single quotes for strings
- Short array syntax
- Alphabetically ordered imports
- Trailing commas in multiline constructs
- All classes use `readonly` properties where applicable
- Constructor promotion preferred

## Namespace
- `Kexxt\Datapack\` maps to `src/`
- `Kexxt\Datapack\Tests\` maps to `tests/`

## Testing
- Pest v3 for testing
- Tests in `tests/Unit/` and `tests/Feature/`
- Test fixtures in `tests/Fixtures/`
- Run: `./vendor/bin/pest`

## Static Analysis
- PHPStan level 8
- Run: `./vendor/bin/phpstan analyse`

## Commit Format
- `type: description` (lowercase)
- Types: feat, fix, refactor, test, docs, chore
- Examples: `feat: add transformer pipeline`, `fix: handle nullable nested DTOs`

## Architecture
- Reflection-based metadata extraction with caching
- HydrationPipeline for type coercion and transformers
- Attribute-based configuration (#[CastToDate], #[Trim], etc.)
- No magic methods, no code generation
- PSR-11 container support optional
