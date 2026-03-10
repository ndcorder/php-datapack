<?php

declare(strict_types=1);

namespace Kexxt\Datapack\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_PROPERTY | Attribute::TARGET_PARAMETER)]
class CastToDate
{
    public function __construct(
        public readonly ?string $format = null,
        public readonly ?string $timezone = null,
    ) {}
}
