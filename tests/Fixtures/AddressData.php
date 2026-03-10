<?php

declare(strict_types=1);

namespace Kexxt\Datapack\Tests\Fixtures;

use Kexxt\Datapack\Data;

class AddressData extends Data
{
    public function __construct(
        public readonly string $street,
        public readonly string $city,
        public readonly string $zip,
    ) {}
}
