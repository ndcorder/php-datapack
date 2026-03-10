<?php

declare(strict_types=1);

namespace Kexxt\Datapack\Attributes;

use Attribute;
use Kexxt\Datapack\Contracts\CastInterface;

#[Attribute(Attribute::TARGET_PROPERTY | Attribute::TARGET_PARAMETER)]
class CastWith
{
    /**
     * @param class-string<CastInterface> $casterClass
     * @param array<string, mixed> $args
     */
    public function __construct(
        public readonly string $casterClass,
        public readonly array $args = [],
    ) {}
}
