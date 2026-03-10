<?php

declare(strict_types=1);

namespace Kexxt\Datapack\Tests\Fixtures;

use Kexxt\Datapack\Attributes\Lowercase;
use Kexxt\Datapack\Attributes\MapFrom;
use Kexxt\Datapack\Attributes\MapTo;
use Kexxt\Datapack\Attributes\Trim;
use Kexxt\Datapack\Attributes\Uppercase;
use Kexxt\Datapack\Data;

class TransformedData extends Data
{
    public function __construct(
        #[Trim]
        #[Uppercase]
        public readonly string $shout,
        #[Lowercase]
        public readonly string $whisper,
        #[MapFrom('input_key')]
        #[MapTo('output_key')]
        public readonly string $mapped,
    ) {}
}
