<?php

declare(strict_types=1);

namespace Kexxt\Datapack\Casts;

use DateTimeImmutable;
use DateTimeZone;
use Kexxt\Datapack\Contracts\CastInterface;
use Kexxt\Datapack\Exceptions\CastException;

class DateTimeCast implements CastInterface
{
    public function __construct(
        private readonly ?string $format = null,
        private readonly ?string $timezone = null,
    ) {}

    /**
     * @param array<string, mixed> $context
     */
    public function cast(mixed $value, string $propertyName, array $context = []): DateTimeImmutable
    {
        if ($value instanceof DateTimeImmutable) {
            return $value;
        }

        if ($value instanceof \DateTime) {
            return DateTimeImmutable::createFromMutable($value);
        }

        if (! is_string($value) && ! is_int($value)) {
            throw CastException::failed(self::class, $propertyName, 'expected string, int, or DateTimeImmutable');
        }

        $tz = $this->timezone ? new DateTimeZone($this->timezone) : null;

        if ($this->format !== null) {
            $result = DateTimeImmutable::createFromFormat($this->format, (string) $value, $tz);
            if ($result === false) {
                throw CastException::failed(self::class, $propertyName, "failed to parse '{$value}' with format '{$this->format}'");
            }
            return $result;
        }

        try {
            return new DateTimeImmutable((string) $value, $tz);
        } catch (\Exception $e) {
            throw CastException::failed(self::class, $propertyName, $e->getMessage());
        }
    }
}
