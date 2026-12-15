<?php

declare(strict_types=1);

namespace EnumOptions\Tests\Fixtures;

use EnumOptions\HasOptions;

/** Declared out of value order, to show the options follow the declaration. */
enum Priority: int
{
    use HasOptions;

    case High = 3;
    case Low = 1;
    case Normal = 2;

    public function label(): string
    {
        return match ($this) {
            self::High   => 'High',
            self::Low    => 'Low',
            self::Normal => 'Normal',
        };
    }
}
