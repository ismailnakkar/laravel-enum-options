<?php

declare(strict_types=1);

namespace EnumOptions\Tests\Fixtures;

use EnumOptions\HasOptions;

/** A string-backed enum whose values look like numbers. */
enum RetiredCode: string
{
    use HasOptions;

    case Seven = '7';
    case Padded = '07';

    public function label(): string
    {
        return match ($this) {
            self::Seven  => 'Seven',
            self::Padded => 'Padded seven',
        };
    }
}
