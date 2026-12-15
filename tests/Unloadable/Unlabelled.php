<?php

declare(strict_types=1);

namespace EnumOptions\Tests\Unloadable;

use EnumOptions\HasOptions;

/**
 * Uses the trait without `label()`, so PHP refuses to load it. Only `OptionsTest` loads it, in a PHP process of its
 * own; PHPStan leaves this folder out.
 */
enum Unlabelled: string
{
    use HasOptions;

    case Only = 'only';
}
