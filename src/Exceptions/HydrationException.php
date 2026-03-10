<?php

declare(strict_types=1);

namespace Kexxt\Datapack\Exceptions;

use RuntimeException;

class HydrationException extends RuntimeException
{
    public static function missingProperty(string $class, string $property): self
    {
        return new self("Missing required property '{$property}' for {$class}");
    }

    public static function invalidType(string $class, string $property, string $expected, string $given): self
    {
        return new self("Property '{$property}' on {$class} expects {$expected}, got {$given}");
    }

    public static function invalidInput(string $class, string $reason): self
    {
        return new self("Cannot hydrate {$class}: {$reason}");
    }
}
