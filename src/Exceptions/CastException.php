<?php

declare(strict_types=1);

namespace Kexxt\Datapack\Exceptions;

use RuntimeException;

class CastException extends RuntimeException
{
    public static function failed(string $caster, string $property, string $reason): self
    {
        return new self("Cast {$caster} failed for property '{$property}': {$reason}");
    }
}
