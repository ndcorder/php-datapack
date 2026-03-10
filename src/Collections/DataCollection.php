<?php

declare(strict_types=1);

namespace Kexxt\Datapack\Collections;

use ArrayIterator;
use Countable;
use IteratorAggregate;
use JsonSerializable;
use Kexxt\Datapack\Data;
use Traversable;

/**
 * @template T of Data
 * @implements IteratorAggregate<int, T>
 */
class DataCollection implements Countable, IteratorAggregate, JsonSerializable
{
    /** @var list<T> */
    private array $items;

    /**
     * @param class-string<T> $dataClass
     * @param list<array<string, mixed>|T> $items
     */
    public function __construct(
        private readonly string $dataClass,
        array $items = [],
    ) {
        $this->items = array_values(array_map(
            fn(array|Data $item): Data => $item instanceof Data ? $item : $this->dataClass::from($item),
            $items,
        ));
    }

    /**
     * @return T|null
     */
    public function first(): ?Data
    {
        return $this->items[0] ?? null;
    }

    /**
     * @param callable(T): bool $callback
     * @return self<T>
     */
    public function filter(callable $callback): self
    {
        $collection = clone $this;
        $collection->items = array_values(array_filter($this->items, $callback));
        return $collection;
    }

    /**
     * @template U
     * @param callable(T): U $callback
     * @return list<U>
     */
    public function map(callable $callback): array
    {
        return array_map($callback, $this->items);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function toArray(): array
    {
        return array_map(fn(Data $item): array => $item->toArray(), $this->items);
    }

    public function toJson(int $flags = 0): string
    {
        return json_encode($this->toArray(), $flags | JSON_THROW_ON_ERROR);
    }

    public function count(): int
    {
        return count($this->items);
    }

    /**
     * @return Traversable<int, T>
     */
    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->items);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
