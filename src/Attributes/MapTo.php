<?php

declare(strict_types=1);

namespace Kexxt\Datapack\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_PROPERTY)]
class MapTo
{
    public function __construct(
        public readonly string $name,
    ) {}
}
