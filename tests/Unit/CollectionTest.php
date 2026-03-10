<?php

declare(strict_types=1);

use Kexxt\Datapack\Collections\DataCollection;
use Kexxt\Datapack\Tests\Fixtures\SimpleData;

test('creates a collection from arrays', function () {
    $collection = SimpleData::collection([
        ['name' => 'Alice', 'age' => 30],
        ['name' => 'Bob', 'age' => 25],
    ]);

    expect($collection)->toBeInstanceOf(DataCollection::class)
        ->and($collection)->toHaveCount(2);
});

test('first() returns the first item', function () {
    $collection = SimpleData::collection([
        ['name' => 'Alice', 'age' => 30],
        ['name' => 'Bob', 'age' => 25],
    ]);

    $first = $collection->first();
    expect($first)->toBeInstanceOf(SimpleData::class)
        ->and($first->name)->toBe('Alice');
});

test('first() returns null for empty collection', function () {
    $collection = SimpleData::collection([]);
    expect($collection->first())->toBeNull();
});

test('filter() returns filtered collection', function () {
    $collection = SimpleData::collection([
        ['name' => 'Alice', 'age' => 30],
        ['name' => 'Bob', 'age' => 25],
        ['name' => 'Charlie', 'age' => 35],
    ]);

    $filtered = $collection->filter(fn(SimpleData $d) => $d->age >= 30);

    expect($filtered)->toHaveCount(2)
        ->and($filtered->first()->name)->toBe('Alice');
});

test('map() transforms items', function () {
    $collection = SimpleData::collection([
        ['name' => 'Alice', 'age' => 30],
        ['name' => 'Bob', 'age' => 25],
    ]);

    $names = $collection->map(fn(SimpleData $d) => $d->name);
    expect($names)->toBe(['Alice', 'Bob']);
});

test('toArray() serializes all items', function () {
    $collection = SimpleData::collection([
        ['name' => 'Alice', 'age' => 30],
        ['name' => 'Bob', 'age' => 25],
    ]);

    expect($collection->toArray())->toBe([
        ['name' => 'Alice', 'age' => 30],
        ['name' => 'Bob', 'age' => 25],
    ]);
});

test('toJson() serializes to JSON string', function () {
    $collection = SimpleData::collection([
        ['name' => 'Alice', 'age' => 30],
    ]);

    expect($collection->toJson())->toBe('[{"name":"Alice","age":30}]');
});

test('collection is iterable', function () {
    $collection = SimpleData::collection([
        ['name' => 'Alice', 'age' => 30],
        ['name' => 'Bob', 'age' => 25],
    ]);

    $names = [];
    foreach ($collection as $item) {
        $names[] = $item->name;
    }

    expect($names)->toBe(['Alice', 'Bob']);
});

test('collection is countable', function () {
    $collection = SimpleData::collection([
        ['name' => 'Alice', 'age' => 30],
    ]);

    expect(count($collection))->toBe(1);
});

test('collection implements JsonSerializable', function () {
    $collection = SimpleData::collection([
        ['name' => 'Alice', 'age' => 30],
    ]);

    expect(json_encode($collection))->toBe('[{"name":"Alice","age":30}]');
});
