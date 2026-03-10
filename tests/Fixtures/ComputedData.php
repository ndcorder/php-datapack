<?php

declare(strict_types=1);

namespace Kexxt\Datapack\Tests\Fixtures;

use Kexxt\Datapack\Attributes\Computed;
use Kexxt\Datapack\Data;

class ComputedData extends Data
{
    public function __construct(
        public readonly string $firstName,
        public readonly string $lastName,
        #[Computed]
        public readonly ?string $fullName = null,
    ) {}
}
