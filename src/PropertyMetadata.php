<?php

declare(strict_types=1);

namespace Kexxt\Datapack;

use Kexxt\Datapack\Attributes\CastToDate;
use Kexxt\Datapack\Attributes\CastWith;
use Kexxt\Datapack\Attributes\Computed;
use Kexxt\Datapack\Attributes\Hidden;
use Kexxt\Datapack\Attributes\Lowercase;
use Kexxt\Datapack\Attributes\MapFrom;
use Kexxt\Datapack\Attributes\MapTo;
use Kexxt\Datapack\Attributes\Trim;
use Kexxt\Datapack\Attributes\Uppercase;
use Kexxt\Datapack\Attributes\WithoutValidation;
use Kexxt\Datapack\Casts\DateTimeCast;
use Kexxt\Datapack\Contracts\CastInterface;
use ReflectionNamedType;
use ReflectionParameter;

class PropertyMetadata
{
    public readonly string $name;
    public readonly bool $isNullable;
    public readonly bool $hasDefault;
    public readonly mixed $default;
    public readonly ?string $typeName;
    public readonly bool $isBuiltin;
    public readonly bool $isEnum;
    public readonly bool $isData;
    public readonly bool $isHidden;
    public readonly bool $isComputed;
    public readonly bool $skipValidation;
    public readonly ?string $mapFrom;
    public readonly ?string $mapTo;
    public readonly ?CastInterface $cast;

    /** @var list<\Closure(mixed): mixed> */
    public readonly array $transformers;

    public function __construct(ReflectionParameter $param)
    {
        $this->name = $param->getName();
        $this->hasDefault = $param->isDefaultValueAvailable();
        $this->default = $this->hasDefault ? $param->getDefaultValue() : null;

        $type = $param->getType();
        if ($type instanceof ReflectionNamedType) {
            $this->typeName = $type->getName();
            $this->isNullable = $type->allowsNull();
            $this->isBuiltin = $type->isBuiltin();
            $this->isEnum = ! $type->isBuiltin() && enum_exists($this->typeName);
            $this->isData = ! $type->isBuiltin() && is_subclass_of($this->typeName, Data::class);
        } else {
            $this->typeName = null;
            $this->isNullable = true;
            $this->isBuiltin = false;
            $this->isEnum = false;
            $this->isData = false;
        }

        $attrs = $param->getAttributes();
        $this->isHidden = $this->hasAttribute($attrs, Hidden::class);
        $this->isComputed = $this->hasAttribute($attrs, Computed::class);
        $this->skipValidation = $this->hasAttribute($attrs, WithoutValidation::class);
        $this->mapFrom = $this->getAttributeArg($attrs, MapFrom::class, 'name');
        $this->mapTo = $this->getAttributeArg($attrs, MapTo::class, 'name');
        $this->cast = $this->resolveCast($attrs);
        $this->transformers = $this->resolveTransformers($attrs);
    }

    public function inputKey(): string
    {
        return $this->mapFrom ?? $this->name;
    }

    public function outputKey(): string
    {
        return $this->mapTo ?? $this->name;
    }

    /**
     * @param list<\ReflectionAttribute<object>> $attrs
     * @param class-string $class
     */
    private function hasAttribute(array $attrs, string $class): bool
    {
        foreach ($attrs as $attr) {
            if ($attr->getName() === $class) {
                return true;
            }
        }
        return false;
    }

    /**
     * @param list<\ReflectionAttribute<object>> $attrs
     * @param class-string $class
     */
    private function getAttributeArg(array $attrs, string $class, string $arg): ?string
    {
        foreach ($attrs as $attr) {
            if ($attr->getName() === $class) {
                $instance = $attr->newInstance();
                return $instance->{$arg}; // @phpstan-ignore property.dynamicName
            }
        }
        return null;
    }

    /**
     * @param list<\ReflectionAttribute<object>> $attrs
     */
    private function resolveCast(array $attrs): ?CastInterface
    {
        foreach ($attrs as $attr) {
            if ($attr->getName() === CastWith::class) {
                /** @var CastWith $instance */
                $instance = $attr->newInstance();
                $class = $instance->casterClass;
                return new $class(...$instance->args);
            }
            if ($attr->getName() === CastToDate::class) {
                /** @var CastToDate $instance */
                $instance = $attr->newInstance();
                return new DateTimeCast($instance->format, $instance->timezone);
            }
        }
        return null;
    }

    /**
     * @param list<\ReflectionAttribute<object>> $attrs
     * @return list<\Closure(mixed): mixed>
     */
    private function resolveTransformers(array $attrs): array
    {
        $transformers = [];
        foreach ($attrs as $attr) {
            if ($attr->getName() === Trim::class) {
                $transformers[] = static fn(mixed $v): mixed => is_string($v) ? trim($v) : $v;
            }
            if ($attr->getName() === Uppercase::class) {
                $transformers[] = static fn(mixed $v): mixed => is_string($v) ? mb_strtoupper($v) : $v;
            }
            if ($attr->getName() === Lowercase::class) {
                $transformers[] = static fn(mixed $v): mixed => is_string($v) ? mb_strtolower($v) : $v;
            }
        }
        return $transformers;
    }
}
