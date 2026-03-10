<?php

declare(strict_types=1);

namespace Kexxt\Datapack\Tests\Fixtures;

use Kexxt\Datapack\Attributes\CastWith;
use Kexxt\Datapack\Data;

class CastWithData extends Data
{
    public function __construct(
        #[CastWith(UppercaseCast::class)]
        public readonly string $title,
        public readonly string $body,
    ) {}
}
