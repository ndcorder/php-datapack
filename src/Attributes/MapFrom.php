<?php

declare(strict_types=1);

namespace Kexxt\Datapack\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_PROPERTY | Attribute::TARGET_PARAMETER)]
class MapFrom
{
    public function __construct(
        public readonly string $name,
    ) {}
}
