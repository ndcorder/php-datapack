<?php

declare(strict_types=1);

use Kexxt\Datapack\Contracts\ValidatorInterface;
use Kexxt\Datapack\Data;
use Kexxt\Datapack\Exceptions\ValidationException;
use Kexxt\Datapack\Tests\Fixtures\SimpleData;

test('validate returns errors from validator', function () {
    $validator = new class () implements ValidatorInterface {
        public function validate(Data $data): array
        {
            return ['name' => ['Name is required']];
        }
    };

    $data = SimpleData::from(['name' => '', 'age' => 30]);
    $errors = $data->validate($validator);

    expect($errors)->toBe(['name' => ['Name is required']]);
});

test('validate returns empty array when valid', function () {
    $validator = new class () implements ValidatorInterface {
        public function validate(Data $data): array
        {
            return [];
        }
    };

    $data = SimpleData::from(['name' => 'Alice', 'age' => 30]);
    $errors = $data->validate($validator);

    expect($errors)->toBe([]);
});

test('validateOrFail throws ValidationException', function () {
    $validator = new class () implements ValidatorInterface {
        public function validate(Data $data): array
        {
            return ['name' => ['Name is required']];
        }
    };

    $data = SimpleData::from(['name' => '', 'age' => 30]);
    $data->validateOrFail($validator);
})->throws(ValidationException::class);

test('validateOrFail returns self when valid', function () {
    $validator = new class () implements ValidatorInterface {
        public function validate(Data $data): array
        {
            return [];
        }
    };

    $data = SimpleData::from(['name' => 'Alice', 'age' => 30]);
    $result = $data->validateOrFail($validator);

    expect($result)->toBe($data);
});

test('ValidationException contains errors', function () {
    $validator = new class () implements ValidatorInterface {
        public function validate(Data $data): array
        {
            return [
                'name' => ['too short', 'required'],
                'age' => ['must be positive'],
            ];
        }
    };

    $data = SimpleData::from(['name' => '', 'age' => -1]);

    try {
        $data->validateOrFail($validator);
        $this->fail('Expected ValidationException');
    } catch (ValidationException $e) {
        expect($e->errors)->toHaveCount(2)
            ->and($e->errors['name'])->toBe(['too short', 'required'])
            ->and($e->getMessage())->toContain('3 error(s)');
    }
});
