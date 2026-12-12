<?php

declare(strict_types=1);

namespace App\Tests\Contract;

use App\Domain\Visits;
use App\Infrastructure\FileVisits;
use App\Infrastructure\InMemoryVisits;
use Closure;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

use function Safe\unlink;

/**
 * A contract test: the same cases for every adapter of `Visits`, the in-memory one the
 * application tests use and the file the application runs on. If the two ever differ, the
 * application tests would pass on a fake that behaves unlike the real store; this fails first.
 */
final class VisitsTest extends TestCase
{
    /** @var list<string> files made by the tests, removed after each */
    private static array $files = [];

    /** @return iterable<string, array{Closure(): Visits}> */
    public static function adapters(): iterable
    {
        yield 'in memory' => [static fn (): Visits => new InMemoryVisits()];
        yield 'a JSON file' => [static fn (): Visits => new FileVisits(self::file())];
    }

    protected function tearDown(): void
    {
        foreach (self::$files as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }
        self::$files = [];
    }

    /** @param Closure(): Visits $adapter */
    #[DataProvider('adapters')]
    public function testAFirstVisitIsNumber1(Closure $adapter): void
    {
        self::assertSame(1, $adapter()->count('ada'));
    }

    /** @param Closure(): Visits $adapter */
    #[DataProvider('adapters')]
    public function testEachVisitIsTheNextNumber(Closure $adapter): void
    {
        $visits = $adapter();

        self::assertSame([1, 2, 3], [$visits->count('ada'), $visits->count('ada'), $visits->count('ada')]);
    }

    /** @param Closure(): Visits $adapter */
    #[DataProvider('adapters')]
    public function testEachNameIsCountedOnItsOwn(Closure $adapter): void
    {
        $visits = $adapter();
        $visits->count('ada');
        $visits->count('ada');

        self::assertSame([1, 3], [$visits->count('alan'), $visits->count('ada')]);
    }

    /** @param Closure(): Visits $adapter */
    #[DataProvider('adapters')]
    public function testNamesDifferingInCaseAreDifferentNames(Closure $adapter): void
    {
        $visits = $adapter();
        $visits->count('ada');

        self::assertSame(1, $visits->count('Ada'));
    }

    private static function file(): string
    {
        return self::$files[] = sys_get_temp_dir() . '/visits-' . bin2hex(random_bytes(6)) . '.json';
    }
}
