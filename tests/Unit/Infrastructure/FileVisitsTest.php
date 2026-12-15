<?php

declare(strict_types=1);

namespace App\Tests\Unit\Infrastructure;

use App\Infrastructure\FileVisits;
use App\Tests\TestName;
use PHPUnit\Framework\TestCase;
use RuntimeException;

use function Safe\file_get_contents;
use function Safe\file_put_contents;
use function Safe\rmdir;
use function Safe\tempnam;
use function Safe\touch;
use function Safe\unlink;

/**
 * A unit test: what only the file store does (its folder made, a file a person wrote rewritten
 * whole, two processes counting at once), and the store down, as `Visits` says it can be: whatever
 * fails is a RuntimeException naming the file. What it counts is the contract test's
 * (tests/Contract/).
 */
final class FileVisitsTest extends TestCase
{
    private string $file;

    protected function setUp(): void
    {
        $this->file = tempnam(sys_get_temp_dir(), 'visits');
    }

    protected function tearDown(): void
    {
        unlink($this->file);
    }

    public function testTheFolderIsMadeAtTheFirstVisit(): void
    {
        $folder = "$this->file-folder/visits";

        self::assertSame(1, new FileVisits("$folder/visits.json")->count(TestName::of('ada')));

        unlink("$folder/visits.json");
        rmdir($folder);
        rmdir("$this->file-folder");
    }

    public function testAFileWrittenByHandIsRewrittenWhole(): void
    {
        file_put_contents($this->file, "{\n    \"ada\": 9\n}\n");
        $visits = new FileVisits($this->file);

        self::assertSame([10, 11], [$visits->count(TestName::of('ada')), $visits->count(TestName::of('ada'))]);
        self::assertSame('{"ada":11}', file_get_contents($this->file), 'nothing of the longer text left');
    }

    public function testTwoProcessesCountingAtOnceCountEveryVisit(): void
    {
        // another process counts 300 visits while this one counts and reads, until it is done; the
        // command given as a list, not run through a shell, which Safe's version doesn't take
        // @phpstan-ignore theCodingMachineSafe.function
        $other = proc_open(
            [PHP_BINARY, '-r', sprintf(
                'require %s; $visits = new App\Infrastructure\FileVisits(%s);'
                    . ' for ($i = 0; $i < 300; $i++) { $visits->count(App\Tests\TestName::of("ada")); }',
                var_export(dirname(__DIR__, 3) . '/vendor/autoload.php', true),
                var_export($this->file, true),
            )],
            [],
            $pipes,
        );
        self::assertIsResource($other);
        $visits = new FileVisits($this->file);
        $mine = 0;
        $seen = [];
        $exitCode = null; // the other process's, given once: by the first look after it ended
        while ($mine < 300 || $exitCode === null) {
            $visits->count(TestName::of('ada'));
            ++$mine;
            $seen[] = $visits->of(TestName::of('ada'))->visits;
            $status = proc_get_status($other);
            if (!$status['running'] && $exitCode === null) {
                $exitCode = $status['exitcode'];
            }
        }

        self::assertSame(0, $exitCode, 'the other process counted its 300');
        self::assertSame($mine + 300, $visits->of(TestName::of('ada'))->visits, 'no visit lost');
        self::assertSame([], array_filter($seen, static fn (int $count): bool => $count < 1), 'never read mid-write');
    }

    public function testAFileThatIsNotJsonIsTheStoreDown(): void
    {
        file_put_contents($this->file, 'not JSON');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessageIsOrContains("Visits can't be counted in $this->file");
        new FileVisits($this->file)->count(TestName::of('ada'));
    }

    public function testAFileCountingSomethingElseIsTheStoreDown(): void
    {
        file_put_contents($this->file, '{"ada": "three"}');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessageIsOrContains("$this->file counts \"ada\" wrong");
        new FileVisits($this->file)->count(TestName::of('ada'));
    }

    public function testAFileNotThereYetHasNoVisits(): void
    {
        unlink($this->file);

        self::assertSame(0, new FileVisits($this->file)->of(TestName::of('ada'))->visits);
        touch($this->file); // for tearDown
    }

    public function testAFileThatIsNotJsonCannotBeReadEither(): void
    {
        file_put_contents($this->file, 'not JSON');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessageIsOrContains("Visits can't be read in $this->file");
        new FileVisits($this->file)->of(TestName::of('ada'));
    }
}
