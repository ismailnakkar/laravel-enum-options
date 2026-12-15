<?php

declare(strict_types=1);

namespace EnumOptions\Tests\Fixtures;

use EnumOptions\HasOptions;

/** A label that follows the language of the moment, as a translated one does. */
enum Greeting: string
{
    use HasOptions;

    case Hello = 'hello';

    public function label(): string
    {
        return match ($this) {
            self::Hello => Language::$current === 'fr' ? 'Bonjour' : 'Hello',
        };
    }
}
