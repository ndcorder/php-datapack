<?php

declare(strict_types=1);

use Kexxt\Datapack\Exceptions\HydrationException;
use Kexxt\Datapack\Tests\Fixtures\AddressData;
use Kexxt\Datapack\Tests\Fixtures\NullableData;
use Kexxt\Datapack\Tests\Fixtures\Role;
use Kexxt\Datapack\Tests\Fixtures\SimpleData;
use Kexxt\Datapack\Tests\Fixtures\UserData;

test('hydrates from array', function () {
    $data = SimpleData::from(['name' => 'Alice', 'age' => 30]);

    expect($data)->toBeInstanceOf(SimpleData::class)
        ->and($data->name)->toBe('Alice')
        ->and($data->age)->toBe(30);
});

test('hydrates from JSON string', function () {
    $json = json_encode(['name' => 'Bob', 'age' => 25]);
    $data = SimpleData::from($json);

    expect($data->name)->toBe('Bob')
        ->and($data->age)->toBe(25);
});

test('hydrates from stdClass', function () {
    $obj = new stdClass();
    $obj->name = 'Charlie';
    $obj->age = 40;

    $data = SimpleData::from($obj);
    expect($data->name)->toBe('Charlie')
        ->and($data->age)->toBe(40);
});

test('hydrates nested DTOs', function () {
    $data = UserData::from([
        'name' => 'Alice',
        'birthDate' => '1990-01-15',
        'role' => 'admin',
        'address' => [
            'street' => '123 Main St',
            'city' => 'Springfield',
            'zip' => '62701',
        ],
    ]);

    expect($data->address)->toBeInstanceOf(AddressData::class)
        ->and($data->address->city)->toBe('Springfield');
});

test('hydrates enums', function () {
    $data = UserData::from([
        'name' => 'Alice',
        'birthDate' => '1990-01-15',
        'role' => 'admin',
        'address' => ['street' => 'x', 'city' => 'y', 'zip' => 'z'],
    ]);

    expect($data->role)->toBe(Role::Admin);
});

test('hydrates DateTimeImmutable with CastToDate', function () {
    $data = UserData::from([
        'name' => 'Alice',
        'birthDate' => '1990-01-15',
        'role' => 'user',
        'address' => ['street' => 'x', 'city' => 'y', 'zip' => 'z'],
    ]);

    expect($data->birthDate)->toBeInstanceOf(DateTimeImmutable::class)
        ->and($data->birthDate->format('Y-m-d'))->toBe('1990-01-15');
});

test('handles nullable properties', function () {
    $data = NullableData::from(['required' => 'hello']);

    expect($data->required)->toBe('hello')
        ->and($data->optional)->toBeNull()
        ->and($data->withDefault)->toBe('default');
});

test('handles explicit null for nullable property', function () {
    $data = NullableData::from(['required' => 'hello', 'optional' => null]);

    expect($data->optional)->toBeNull();
});

test('throws on missing required property', function () {
    SimpleData::from(['name' => 'Alice']);
})->throws(HydrationException::class, "Missing required property 'age'");

test('throws on invalid JSON', function () {
    SimpleData::from('not json');
})->throws(HydrationException::class, 'invalid JSON string');

test('coerces string to int', function () {
    $data = SimpleData::from(['name' => 'Alice', 'age' => '30']);
    expect($data->age)->toBe(30);
});

test('passes through already-typed enum values', function () {
    $data = UserData::from([
        'name' => 'Alice',
        'birthDate' => '1990-01-15',
        'role' => Role::Guest,
        'address' => ['street' => 'x', 'city' => 'y', 'zip' => 'z'],
    ]);

    expect($data->role)->toBe(Role::Guest);
});

test('passes through already-constructed nested Data', function () {
    $address = AddressData::from(['street' => 'x', 'city' => 'y', 'zip' => 'z']);
    $data = UserData::from([
        'name' => 'Alice',
        'birthDate' => '1990-01-15',
        'role' => 'user',
        'address' => $address,
    ]);

    expect($data->address)->toBe($address);
});

test('throws on null for non-nullable property', function () {
    SimpleData::from(['name' => null, 'age' => 30]);
})->throws(HydrationException::class, 'expects string, got null');
