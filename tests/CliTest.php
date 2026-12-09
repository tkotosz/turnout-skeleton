<?php

declare(strict_types=1);

namespace App\Tests;

use App\Hello\HelloCommand;
use App\Hello\HelloInput;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Application;
use Symfony\Component\Console\Tester\ApplicationTester;
use Turnout\Console\Outcome;
use Turnout\Kernel;
use Turnout\Trace\Traces;

/** Console commands run as `vendor/bin/turnout` runs them: the project booted, the command line given. */
final class CliTest extends TestCase
{
    public function testAGreetingForTheNameTyped(): void
    {
        $console = new Application();
        $console->setAutoExit(false);
        $console->addCommands(Kernel::boot(dirname(__DIR__), [Traces::class => null])->commands());
        $tester = new ApplicationTester($console);

        self::assertSame(0, $tester->run(['command' => 'app:hello', 'name' => 'ada']));
        self::assertSame("Hello, ada!\n", $tester->getDisplay());
    }

    public function testACommandsPipelineIsTestedOnItsInput(): void
    {
        $pipeline = new HelloCommand()()->resolve(static fn (string $class): object => new $class());

        self::assertEquals(Outcome::text('Hello, world!'), $pipeline->run(new HelloInput()));
    }
}
