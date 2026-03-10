<?php

declare(strict_types=1);

namespace Kexxt\Datapack\Tests\Fixtures;

use DateTimeImmutable;
use Kexxt\Datapack\Attributes\CastToDate;
use Kexxt\Datapack\Attributes\Hidden;
use Kexxt\Datapack\Attributes\Trim;
use Kexxt\Datapack\Data;

class UserData extends Data
{
    public function __construct(
        #[Trim]
        public readonly string $name,
        #[CastToDate]
        public readonly DateTimeImmutable $birthDate,
        public readonly Role $role,
        public readonly AddressData $address,
        #[Hidden]
        public readonly ?string $secret = null,
    ) {}
}
