<?php

declare(strict_types=1);

namespace Kexxt\Datapack\Tests\Fixtures;

use Kexxt\Datapack\Contracts\CastInterface;

class UppercaseCast implements CastInterface
{
    public function cast(mixed $value, string $propertyName, array $context = []): string
    {
        return mb_strtoupper((string) $value);
    }
}
