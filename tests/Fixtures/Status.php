<?php

declare(strict_types=1);

namespace EnumOptions\Tests\Fixtures;

use EnumOptions\HasOptions;

enum Status: string
{
    use HasOptions;

    case Pending = 'pending';
    case Paid = 'paid';
    case Refused = 'refused';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Paid    => 'Paid',
            self::Refused => 'Refused',
        };
    }
}
