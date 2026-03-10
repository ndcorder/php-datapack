<?php

declare(strict_types=1);

namespace Kexxt\Datapack\Contracts;

interface CastInterface
{
    /**
     * @param array<string, mixed> $context
     */
    public function cast(mixed $value, string $propertyName, array $context = []): mixed;
}
