<?php

declare(strict_types=1);

namespace Kexxt\Datapack\Tests\Fixtures;

enum Role: string
{
    case Admin = 'admin';
    case User = 'user';
    case Guest = 'guest';
}
