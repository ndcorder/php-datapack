<?php

declare(strict_types=1);

use Kexxt\Datapack\Tests\Fixtures\NullableData;
use Kexxt\Datapack\Tests\Fixtures\SimpleData;
use Kexxt\Datapack\Tests\Fixtures\UserData;

test('serializes to array', function () {
    $data = SimpleData::from(['name' => 'Alice', 'age' => 30]);

    expect($data->toArray())->toBe(['name' => 'Alice', 'age' => 30]);
});

test('serializes to JSON', function () {
    $data = SimpleData::from(['name' => 'Alice', 'age' => 30]);

    expect($data->toJson())->toBe('{"name":"Alice","age":30}');
});

test('serializes nested DTOs', function () {
    $data = UserData::from([
        'name' => 'Alice',
        'birthDate' => '1990-01-15T00:00:00+00:00',
        'role' => 'admin',
        'address' => ['street' => '123 Main', 'city' => 'Springfield', 'zip' => '62701'],
    ]);

    $arr = $data->toArray();
    expect($arr['address'])->toBe([
        'street' => '123 Main',
        'city' => 'Springfield',
        'zip' => '62701',
    ]);
});

test('serializes enums to their backed value', function () {
    $data = UserData::from([
        'name' => 'Alice',
        'birthDate' => '1990-01-15',
        'role' => 'admin',
        'address' => ['street' => 'x', 'city' => 'y', 'zip' => 'z'],
    ]);

    expect($data->toArray()['role'])->toBe('admin');
});

test('serializes DateTimeImmutable to ATOM format', function () {
    $data = UserData::from([
        'name' => 'Alice',
        'birthDate' => '1990-01-15T00:00:00+00:00',
        'role' => 'user',
        'address' => ['street' => 'x', 'city' => 'y', 'zip' => 'z'],
    ]);

    expect($data->toArray()['birthDate'])->toBe('1990-01-15T00:00:00+00:00');
});

test('excludes hidden fields from serialization', function () {
    $data = UserData::from([
        'name' => 'Alice',
        'birthDate' => '1990-01-15',
        'role' => 'user',
        'address' => ['street' => 'x', 'city' => 'y', 'zip' => 'z'],
        'secret' => 'password123',
    ]);

    expect($data->toArray())->not->toHaveKey('secret')
        ->and($data->secret)->toBe('password123');
});

test('implements JsonSerializable', function () {
    $data = SimpleData::from(['name' => 'Alice', 'age' => 30]);

    expect(json_encode($data))->toBe('{"name":"Alice","age":30}');
});

test('serializes with defaults', function () {
    $data = NullableData::from(['required' => 'hello']);

    expect($data->toArray())->toBe([
        'required' => 'hello',
        'optional' => null,
        'withDefault' => 'default',
    ]);
});
