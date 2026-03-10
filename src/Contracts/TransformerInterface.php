<?php

declare(strict_types=1);

namespace Kexxt\Datapack\Contracts;

interface TransformerInterface
{
    public function transform(mixed $value): mixed;
}
