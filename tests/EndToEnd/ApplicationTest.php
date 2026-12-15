<?php

declare(strict_types=1);

namespace App\Tests\EndToEnd;

use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Application;
use Symfony\Component\Console\Tester\ApplicationTester;
use Turnout\Kernel;
use Turnout\Testing\Requests;
use Turnout\Testing\Responses;
use Turnout\Trace\Traces;

use function Safe\file_get_contents;
use function Safe\json_decode;
use function Safe\unlink;

/**
 * End to end, a few on purpose: the project booted as `public/index.php` and `vendor/bin/turnout`
 * boot it (its real container and config/services.php), one request and one command, the visits
 * counted in a file of their own (VISITS_FILE, as a server would set it). The rules are the
 * features', the answers the port tests'.
 */
final class ApplicationTest extends TestCase
{
    private string $file;

    protected function setUp(): void
    {
        $this->file = sys_get_temp_dir() . '/visits-' . bin2hex(random_bytes(6)) . '.json';
        // set as a server sets it: a real variable, which .env never overrides. A kernel booted
        // earlier in this process (a port test's) recorded .env's variables as its own
        // (symfony/dotenv's SYMFONY_DOTENV_VARS), and the next boot would put .env's VISITS_FILE
        // back: that record is dropped, so what is set now counts as the real environment's
        unset($_SERVER['SYMFONY_DOTENV_VARS'], $_ENV['SYMFONY_DOTENV_VARS']);
        $_SERVER['VISITS_FILE'] = $this->file;
    }

    protected function tearDown(): void
    {
        unset($_SERVER['VISITS_FILE'], $_ENV['VISITS_FILE']);
        if (is_file($this->file)) {
            unlink($this->file);
        }
    }

    public function testARequestIsAnswered(): void
    {
        $answer = $this->kernel()->handle(Requests::form('/visits', ['name' => 'ada']));

        self::assertSame(201, Responses::status($answer));
        self::assertSame(['ada' => 1], json_decode(file_get_contents($this->file), true));
    }

    public function testACommandIsRun(): void
    {
        $console = new Application();
        $console->setAutoExit(false);
        $console->addCommands($this->kernel()->commands());
        $tester = new ApplicationTester($console);

        self::assertSame(0, $tester->run(['command' => 'app:visit', 'name' => 'ada']));
        self::assertSame("Hello, ada! This is your 1st visit.\n", $tester->getDisplay());
    }

    private function kernel(): Kernel
    {
        return Kernel::boot(dirname(__DIR__, 2), [Traces::class => null]);
    }
}
