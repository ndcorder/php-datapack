<?php

declare(strict_types=1);

namespace Kexxt\Datapack\Tests\Fixtures;

use Kexxt\Datapack\Data;

class NullableData extends Data
{
    public function __construct(
        public readonly string $required,
        public readonly ?string $optional = null,
        public readonly string $withDefault = 'default',
    ) {}
}
