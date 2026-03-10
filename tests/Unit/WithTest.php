<?php

declare(strict_types=1);

use Kexxt\Datapack\Tests\Fixtures\SimpleData;

test('with() returns a new instance with changed property', function () {
    $original = SimpleData::from(['name' => 'Alice', 'age' => 30]);
    $modified = $original->with('name', 'Bob');

    expect($modified)->not->toBe($original)
        ->and($modified->name)->toBe('Bob')
        ->and($modified->age)->toBe(30)
        ->and($original->name)->toBe('Alice');
});

test('with() preserves other properties', function () {
    $original = SimpleData::from(['name' => 'Alice', 'age' => 30]);
    $modified = $original->with('age', 31);

    expect($modified->name)->toBe('Alice')
        ->and($modified->age)->toBe(31);
});

test('with() throws on invalid property name', function () {
    $data = SimpleData::from(['name' => 'Alice', 'age' => 30]);
    $data->with('nonExistent', 'value');
})->throws(InvalidArgumentException::class, "Property 'nonExistent' does not exist");
