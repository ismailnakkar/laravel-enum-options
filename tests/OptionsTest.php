<?php

declare(strict_types=1);

namespace EnumOptions\Tests;

use EnumOptions\Tests\Fixtures\Greeting;
use EnumOptions\Tests\Fixtures\Language;
use EnumOptions\Tests\Fixtures\Priority;
use EnumOptions\Tests\Fixtures\RetiredCode;
use EnumOptions\Tests\Fixtures\Status;
use EnumOptions\Tests\Unloadable\Unlabelled;
use PHPUnit\Framework\Attributes\After;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class OptionsTest extends TestCase
{
    #[After]
    public function speakEnglishAgain(): void
    {
        Language::$current = 'en';
    }

    public function test_a_string_backed_enum_offers_each_label_by_its_value(): void
    {
        $this->assertSame(['pending' => 'Pending', 'paid' => 'Paid', 'refused' => 'Refused'], Status::options());
    }

    public function test_an_int_backed_enum_keys_by_int_in_declaration_order(): void
    {
        $this->assertSame([3 => 'High', 1 => 'Low', 2 => 'Normal'], Priority::options());
    }

    public function test_a_numeric_string_value_is_keyed_as_php_keys_it(): void
    {
        $this->assertSame([7 => 'Seven', '07' => 'Padded seven'], RetiredCode::options());
    }

    public function test_labels_are_read_on_each_call(): void
    {
        $this->assertSame(['hello' => 'Hello'], Greeting::options());

        Language::$current = 'fr';

        $this->assertSame(['hello' => 'Bonjour'], Greeting::options());
    }

    public function test_an_enum_without_a_label_fails_when_it_loads(): void
    {
        [$exitCode, $errors] = $this->load(Unlabelled::class);

        $this->assertSame(255, $exitCode);
        $this->assertStringContainsString('Fatal error', $errors);
        $this->assertStringContainsString('Unlabelled::label', $errors);
    }

    public function test_an_enum_with_a_label_loads_in_the_same_harness(): void
    {
        $this->assertSame([0, ''], $this->load(Status::class));
    }

    /**
     * Loads the enum in a PHP process of its own, as a fatal error at load can't be caught.
     *
     * @param  class-string  $enum
     * @return array{int, string} the exit code and what PHP wrote to stderr
     */
    private function load(string $enum): array
    {
        $process = proc_open(
            [
                PHP_BINARY,
                '-d', 'display_errors=stderr',
                '-d', 'log_errors=0',
                '-d', 'error_reporting=-1',
                '-r', 'require $argv[1]; exit(enum_exists($argv[2]) ? 0 : 1);',
                '--', dirname(__DIR__) . '/vendor/autoload.php', $enum,
            ],
            [1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
            $pipes,
        );

        if ($process === false) {
            throw new RuntimeException('PHP could not be started.');
        }

        stream_get_contents($pipes[1]);
        $errors = (string)stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);

        return [proc_close($process), $errors];
    }
}
