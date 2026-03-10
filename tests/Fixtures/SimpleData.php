<?php

declare(strict_types=1);

namespace Kexxt\Datapack\Tests\Fixtures;

use Kexxt\Datapack\Data;

class SimpleData extends Data
{
    public function __construct(
        public readonly string $name,
        public readonly int $age,
    ) {}
}
