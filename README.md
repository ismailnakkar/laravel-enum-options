# laravel-enum-options

A backed enum's cases as `value => label()`, the shape a `<select>` takes, from one trait. The trait declares
`label()` abstract, so an enum that uses it without one fails when PHP loads it, not when a page first asks for its
options. Pure logic: no service provider, config, routes, storage or translations.

Stable: from 1.0 it grows only by addition. The shape below is a promise: a change to it is a major release.

## Install

Needs PHP 8.4+.

```bash
composer require ismailnakkar/laravel-enum-options
```

## Use

```php
use EnumOptions\HasOptions;

enum Status: string
{
    use HasOptions;

    case Pending = 'pending';
    case Paid = 'paid';

    public function label(): string
    {
        return match ($this) {
            self::Pending => __('Pending'),
            self::Paid => __('Paid'),
        };
    }
}

Status::options(); // ['pending' => 'Pending', 'paid' => 'Paid']
```

`EnumOptions\HasOptions` gives the enum:

| Member                                         | What it is                                                                       |
|------------------------------------------------|----------------------------------------------------------------------------------|
| `abstract public function label(): string`     | The enum writes it: the case's name for a person, translated if the enum wants. |
| `public static function options(): array`      | Every case's `label()` by its `value`, in the order the cases are declared.     |

- **Backed enums only.** `options()` keys by `value`. PHPStan reports the trait on anything that is not a
  `BackedEnum` (`@phpstan-require-implements`). A pure enum has no `value`: its first `options()` call raises PHP's
  "Undefined property" warning, which Laravel's error handler turns into an `ErrorException`.
- **Keys are as PHP writes them.** An int-backed enum's keys are ints. A string value that reads as a whole number
  (`'7'`) becomes the int key `7`, as in any PHP array; `'07'` stays a string. The return type is
  `array<int|string, string>`.
- **Read live.** `options()` calls `label()` on every call and caches nothing, so a translated label is in the locale
  of the moment.
- **A stored value to a label.** Read it into the case once, then ask the case:
  `Status::tryFrom($stored)?->label() ?? $stored`. There is no `labelFor()`: a value turns into a case once, at the
  edge, and the case answers from then on.

## Development

`composer check` runs Pint (`--test`), PHPStan, then PHPUnit. It needs no database or service. One test starts a PHP
process of its own (`PHP_BINARY`), since an enum without `label()` stops PHP with a fatal error when it loads.

## Upgrading

Nothing yet: 1.0 is the first release.

## Licence

MIT.
