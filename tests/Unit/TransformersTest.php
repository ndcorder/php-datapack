<?php

declare(strict_types=1);

use Kexxt\Datapack\Tests\Fixtures\TransformedData;

test('applies Trim transformer', function () {
    $data = TransformedData::from([
        'shout' => '  hello  ',
        'whisper' => 'WORLD',
        'input_key' => 'mapped',
    ]);

    expect($data->shout)->toBe('HELLO');
});

test('applies Uppercase transformer', function () {
    $data = TransformedData::from([
        'shout' => 'hello',
        'whisper' => 'WORLD',
        'input_key' => 'mapped',
    ]);

    expect($data->shout)->toBe('HELLO');
});

test('applies Lowercase transformer', function () {
    $data = TransformedData::from([
        'shout' => 'hello',
        'whisper' => 'WORLD',
        'input_key' => 'mapped',
    ]);

    expect($data->whisper)->toBe('world');
});

test('applies MapFrom during hydration', function () {
    $data = TransformedData::from([
        'shout' => 'hello',
        'whisper' => 'world',
        'input_key' => 'mapped_value',
    ]);

    expect($data->mapped)->toBe('mapped_value');
});

test('applies MapTo during serialization', function () {
    $data = TransformedData::from([
        'shout' => 'hello',
        'whisper' => 'world',
        'input_key' => 'mapped_value',
    ]);

    $arr = $data->toArray();
    expect($arr)->toHaveKey('output_key')
        ->and($arr)->not->toHaveKey('mapped')
        ->and($arr['output_key'])->toBe('mapped_value');
});

test('Trim and Uppercase chain together', function () {
    $data = TransformedData::from([
        'shout' => '  hello world  ',
        'whisper' => 'test',
        'input_key' => 'x',
    ]);

    expect($data->shout)->toBe('HELLO WORLD');
});
