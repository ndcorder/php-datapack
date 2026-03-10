<?php

declare(strict_types=1);

namespace Kexxt\Datapack;

use BackedEnum;
use Kexxt\Datapack\Casts\EnumCast;
use Kexxt\Datapack\Exceptions\HydrationException;

class HydrationPipeline
{
    /**
     * @param class-string<Data> $class
     * @param array<string, mixed> $data
     */
    public static function hydrate(string $class, array $data): Data
    {
        $metadata = DataMetadata::for($class);
        $args = [];

        foreach ($metadata->properties as $prop) {
            if ($prop->isComputed) {
                if ($prop->hasDefault) {
                    $args[$prop->name] = $prop->default;
                } elseif ($prop->isNullable) {
                    $args[$prop->name] = null;
                } else {
                    throw HydrationException::missingProperty($class, $prop->name);
                }
                continue;
            }

            $key = $prop->inputKey();
            $hasValue = array_key_exists($key, $data);

            if (! $hasValue && ! $prop->hasDefault && ! $prop->isNullable) {
                throw HydrationException::missingProperty($class, $key);
            }

            if (! $hasValue) {
                if ($prop->hasDefault) {
                    $args[$prop->name] = $prop->default;
                } else {
                    $args[$prop->name] = null;
                }
                continue;
            }

            $value = $data[$key];

            if ($value === null) {
                if ($prop->isNullable) {
                    $args[$prop->name] = null;
                    continue;
                }
                throw HydrationException::invalidType($class, $prop->name, $prop->typeName ?? 'non-null', 'null');
            }

            // Apply explicit cast
            if ($prop->cast !== null) {
                $value = $prop->cast->cast($value, $prop->name, $data);
            }
            // Auto-cast enums
            elseif ($prop->isEnum && ! ($value instanceof BackedEnum)) {
                /** @var class-string<BackedEnum> $enumClass */
                $enumClass = $prop->typeName;
                $value = (new EnumCast($enumClass))->cast($value, $prop->name, $data);
            }
            // Auto-cast nested Data
            elseif ($prop->isData && is_array($value)) {
                /** @var class-string<Data> $dataClass */
                $dataClass = $prop->typeName;
                $value = $dataClass::from($value);
            }
            // Auto-cast DateTimeImmutable
            elseif ($prop->typeName === \DateTimeImmutable::class && is_string($value)) {
                $value = new \DateTimeImmutable($value);
            }

            // Apply transformers
            foreach ($prop->transformers as $transformer) {
                $value = $transformer($value);
            }

            // Basic type coercion for scalars
            $value = self::coerce($value, $prop);

            $args[$prop->name] = $value;
        }

        return new $class(...$args);
    }

    private static function coerce(mixed $value, PropertyMetadata $prop): mixed
    {
        if (! $prop->isBuiltin || $value === null) {
            return $value;
        }

        return match ($prop->typeName) {
            'int' => is_numeric($value) ? (int) $value : $value,
            'float' => is_numeric($value) ? (float) $value : $value,
            'bool' => is_bool($value) ? $value : (bool) $value,
            'string' => is_scalar($value) ? (string) $value : $value,
            'array' => (array) $value,
            default => $value,
        };
    }
}
