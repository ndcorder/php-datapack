<?php

declare(strict_types=1);

namespace Kexxt\Datapack\Exceptions;

use RuntimeException;

class ValidationException extends RuntimeException
{
    /** @var array<string, list<string>> */
    public readonly array $errors;

    /**
     * @param array<string, list<string>> $errors
     */
    public function __construct(string $class, array $errors)
    {
        $this->errors = $errors;
        $count = array_sum(array_map('count', $errors));
        parent::__construct("Validation failed for {$class} with {$count} error(s)");
    }
}
