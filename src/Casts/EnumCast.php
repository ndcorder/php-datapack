<?php

declare(strict_types=1);

namespace Kexxt\Datapack\Casts;

use BackedEnum;
use Kexxt\Datapack\Contracts\CastInterface;
use Kexxt\Datapack\Exceptions\CastException;

class EnumCast implements CastInterface
{
    /**
     * @param class-string<BackedEnum> $enumClass
     */
    public function __construct(
        private readonly string $enumClass,
    ) {}

    /**
     * @param array<string, mixed> $context
     */
    public function cast(mixed $value, string $propertyName, array $context = []): BackedEnum
    {
        if ($value instanceof $this->enumClass) {
            return $value;
        }

        if (! is_string($value) && ! is_int($value)) {
            throw CastException::failed(self::class, $propertyName, 'expected string, int, or enum instance');
        }

        $result = $this->enumClass::tryFrom($value);

        if ($result === null) {
            throw CastException::failed(self::class, $propertyName, "'{$value}' is not a valid value for {$this->enumClass}");
        }

        return $result;
    }
}
