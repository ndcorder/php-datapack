<?php

declare(strict_types=1);

namespace Kexxt\Datapack\Contracts;

use Kexxt\Datapack\Data;

interface ValidatorInterface
{
    /**
     * @return array<string, list<string>> Property name => list of error messages
     */
    public function validate(Data $data): array;
}
