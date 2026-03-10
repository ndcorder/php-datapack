<?php

declare(strict_types=1);

namespace Kexxt\Datapack;

use JsonSerializable;
use Kexxt\Datapack\Collections\DataCollection;
use Kexxt\Datapack\Contracts\ValidatorInterface;
use Kexxt\Datapack\Exceptions\ValidationException;

abstract class Data implements JsonSerializable
{
    /**
     * Create an instance from an array, JSON string, or object.
     *
     * @param array<string, mixed>|string|object $input
     */
    public static function from(array|string|object $input): static
    {
        $data = self::normalizeInput($input);
        /** @var static */
        return HydrationPipeline::hydrate(static::class, $data);
    }

    /**
     * Create a typed collection from an array of items.
     *
     * @param list<array<string, mixed>> $items
     * @return DataCollection<static>
     */
    public static function collection(array $items): DataCollection
    {
        return new DataCollection(static::class, $items);
    }

    /**
     * Serialize to an associative array.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $metadata = DataMetadata::for(static::class);
        $result = [];

        foreach ($metadata->properties as $prop) {
            if ($prop->isHidden) {
                continue;
            }

            $value = $this->{$prop->name};
            $value = self::serializeValue($value);

            $result[$prop->outputKey()] = $value;
        }

        return $result;
    }

    /**
     * Serialize to a JSON string.
     */
    public function toJson(int $flags = 0): string
    {
        return json_encode($this->toArray(), $flags | JSON_THROW_ON_ERROR);
    }

    /**
     * Create an immutable copy with a changed property.
     *
     * @return static
     */
    public function with(string $property, mixed $value): static
    {
        $metadata = DataMetadata::for(static::class);
        if (! isset($metadata->properties[$property])) {
            throw new \InvalidArgumentException("Property '{$property}' does not exist on " . static::class);
        }

        $data = $this->toRawArray();
        $data[$property] = $value;
        return static::from($data);
    }

    /**
     * Validate using the given validator.
     *
     * @return array<string, list<string>> Empty array if valid
     */
    public function validate(ValidatorInterface $validator): array
    {
        return $validator->validate($this);
    }

    /**
     * Validate and throw if invalid.
     *
     * @throws ValidationException
     */
    public function validateOrFail(ValidatorInterface $validator): static
    {
        $errors = $this->validate($validator);
        if ($errors !== []) {
            throw new ValidationException(static::class, $errors);
        }
        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }

    /**
     * Get raw property values without serialization transforms (no MapTo, no Hidden filtering).
     *
     * @return array<string, mixed>
     */
    private function toRawArray(): array
    {
        $metadata = DataMetadata::for(static::class);
        $result = [];

        foreach ($metadata->properties as $prop) {
            $result[$prop->name] = $this->{$prop->name};
        }

        return $result;
    }

    /**
     * @param array<string, mixed>|string|object $input
     * @return array<string, mixed>
     */
    private static function normalizeInput(array|string|object $input): array
    {
        if (is_array($input)) {
            return $input;
        }

        if (is_string($input)) {
            /** @var array<string, mixed>|null $decoded */
            $decoded = json_decode($input, true);
            if (! is_array($decoded)) {
                throw Exceptions\HydrationException::invalidInput(static::class, 'invalid JSON string');
            }
            return $decoded;
        }

        if ($input instanceof \stdClass) {
            return (array) $input;
        }

        // Try to convert object to array (e.g., from request bodies)
        if (method_exists($input, 'toArray')) {
            return $input->toArray();
        }

        if (method_exists($input, 'getQueryParams') && method_exists($input, 'getParsedBody')) {
            // PSR-7 ServerRequestInterface - merge query and parsed body
            /** @var array<string, mixed> $data */
            $data = $input->getQueryParams();
            /** @var array<string, mixed>|object|null $body */
            $body = $input->getParsedBody();
            if (is_array($body)) {
                $data = array_merge($data, $body);
            }
            return $data;
        }

        return (array) $input;
    }

    private static function serializeValue(mixed $value): mixed
    {
        if ($value instanceof Data) {
            return $value->toArray();
        }

        if ($value instanceof \BackedEnum) {
            return $value->value;
        }

        if ($value instanceof \UnitEnum) {
            return $value->name;
        }

        if ($value instanceof \DateTimeInterface) {
            return $value->format(\DateTimeInterface::ATOM);
        }

        if (is_array($value)) {
            return array_map(self::serializeValue(...), $value);
        }

        return $value;
    }
}
