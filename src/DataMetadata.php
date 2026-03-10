<?php

declare(strict_types=1);

namespace Kexxt\Datapack;

use ReflectionClass;

class DataMetadata
{
    /** @var array<string, PropertyMetadata> */
    public readonly array $properties;

    /** @var array<string, DataMetadata> */
    private static array $cache = [];

    /**
     * @param class-string<Data> $class
     */
    private function __construct(string $class)
    {
        $ref = new ReflectionClass($class);
        $constructor = $ref->getConstructor();

        if ($constructor === null) {
            $this->properties = [];
            return;
        }

        $props = [];
        foreach ($constructor->getParameters() as $param) {
            $meta = new PropertyMetadata($param);
            $props[$meta->name] = $meta;
        }
        $this->properties = $props;
    }

    /**
     * @param class-string<Data> $class
     */
    public static function for(string $class): self
    {
        return self::$cache[$class] ??= new self($class);
    }

    public static function clearCache(): void
    {
        self::$cache = [];
    }
}
