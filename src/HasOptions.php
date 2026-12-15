<?php

declare(strict_types=1);

namespace EnumOptions;

use BackedEnum;

/**
 * For a backed enum: every case's `label()` by its value, for a `<select>`.
 *
 * @phpstan-require-implements BackedEnum
 */
trait HasOptions
{
    /**
     * The case's name for a person. Declared here so an enum that uses the trait without one fails when it loads,
     * not when a page first asks for its options.
     */
    abstract public function label(): string;

    /**
     * Every case's `label()` by its value, in the order the cases are declared. `label()` is read on each call, so a
     * translated label is in the locale of the moment.
     *
     * @return array<int|string, string> PHP keys a numeric string value ('7') as an int
     */
    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }
}
