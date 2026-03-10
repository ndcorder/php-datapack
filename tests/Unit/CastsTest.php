<?php

declare(strict_types=1);

use Kexxt\Datapack\Casts\DateTimeCast;
use Kexxt\Datapack\Casts\EnumCast;
use Kexxt\Datapack\Exceptions\CastException;
use Kexxt\Datapack\Tests\Fixtures\Role;

test('DateTimeCast casts string to DateTimeImmutable', function () {
    $cast = new DateTimeCast();
    $result = $cast->cast('2023-01-15', 'date');

    expect($result)->toBeInstanceOf(DateTimeImmutable::class)
        ->and($result->format('Y-m-d'))->toBe('2023-01-15');
});

test('DateTimeCast with format', function () {
    $cast = new DateTimeCast(format: 'd/m/Y');
    $result = $cast->cast('15/01/2023', 'date');

    expect($result->format('Y-m-d'))->toBe('2023-01-15');
});

test('DateTimeCast passes through DateTimeImmutable', function () {
    $cast = new DateTimeCast();
    $dt = new DateTimeImmutable('2023-01-15');
    $result = $cast->cast($dt, 'date');

    expect($result)->toBe($dt);
});

test('DateTimeCast converts DateTime to DateTimeImmutable', function () {
    $cast = new DateTimeCast();
    $dt = new DateTime('2023-01-15');
    $result = $cast->cast($dt, 'date');

    expect($result)->toBeInstanceOf(DateTimeImmutable::class)
        ->and($result->format('Y-m-d'))->toBe('2023-01-15');
});

test('DateTimeCast throws on invalid input type', function () {
    $cast = new DateTimeCast();
    $cast->cast([], 'date');
})->throws(CastException::class);

test('DateTimeCast throws on invalid format', function () {
    $cast = new DateTimeCast(format: 'Y-m-d');
    $cast->cast('not-a-date', 'date');
})->throws(CastException::class);

test('EnumCast casts string to enum', function () {
    $cast = new EnumCast(Role::class);
    $result = $cast->cast('admin', 'role');

    expect($result)->toBe(Role::Admin);
});

test('EnumCast passes through existing enum', function () {
    $cast = new EnumCast(Role::class);
    $result = $cast->cast(Role::User, 'role');

    expect($result)->toBe(Role::User);
});

test('EnumCast throws on invalid value', function () {
    $cast = new EnumCast(Role::class);
    $cast->cast('invalid', 'role');
})->throws(CastException::class);

test('EnumCast throws on invalid input type', function () {
    $cast = new EnumCast(Role::class);
    $cast->cast([], 'role');
})->throws(CastException::class);

test('CastWith attribute applies custom caster during hydration', function () {
    $data = \Kexxt\Datapack\Tests\Fixtures\CastWithData::from([
        'title' => 'hello world',
        'body' => 'some content',
    ]);

    expect($data->title)->toBe('HELLO WORLD')
        ->and($data->body)->toBe('some content');
});
