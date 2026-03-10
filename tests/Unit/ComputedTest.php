<?php

declare(strict_types=1);

use Kexxt\Datapack\Tests\Fixtures\ComputedData;

test('computed properties are excluded from hydration', function () {
    $data = ComputedData::from([
        'firstName' => 'Alice',
        'lastName' => 'Smith',
    ]);

    expect($data->firstName)->toBe('Alice')
        ->and($data->lastName)->toBe('Smith')
        ->and($data->fullName)->toBeNull();
});

test('computed properties are included in serialization', function () {
    $data = ComputedData::from([
        'firstName' => 'Alice',
        'lastName' => 'Smith',
    ]);

    expect($data->toArray())->toHaveKey('fullName');
});
