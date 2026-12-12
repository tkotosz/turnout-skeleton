<?php

declare(strict_types=1);

namespace App\Tests\Unit\Infrastructure;

use App\Infrastructure\FileVisits;
use App\Tests\TestName;
use PHPUnit\Framework\TestCase;
use RuntimeException;

use function Safe\file_put_contents;
use function Safe\tempnam;
use function Safe\touch;
use function Safe\unlink;

/**
 * A unit test: the file store down, as `Visits` says it can be: whatever fails is a
 * RuntimeException naming the file. What it counts is the contract test's (tests/Contract/).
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
