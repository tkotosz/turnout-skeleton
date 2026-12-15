<?php

declare(strict_types=1);

namespace App\Tests\Contract;

use App\Application\VisitsOf\ReadModel\VisitCount;
use App\Application\VisitsOf\ReadModel\VisitCounts;
use App\Domain\Visits;
use App\Infrastructure\FileVisits;
use App\Infrastructure\InMemoryVisits;
use App\Tests\TestName;
use Closure;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

use function Safe\unlink;

/**
 * A contract test: the same cases for every adapter of `Visits` and of the read model `VisitCounts`
 * (each adapter is both: the read model reads where the visits are counted), the in-memory one the
 * application tests use and the file the application runs on. If the two ever differ, the
 * application tests would pass on a fake that behaves unlike the real store; this fails first.
 */
final class VisitsTest extends TestCase
{
    /** @var list<string> files made by the tests, removed after each */
    private static array $files = [];

    /** @return iterable<string, array{Closure(): (Visits&VisitCounts)}> */
    public static function adapters(): iterable
    {
        yield 'in memory' => [static fn (): InMemoryVisits => new InMemoryVisits()];
        yield 'a JSON file' => [static fn (): FileVisits => new FileVisits(self::file())];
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

    /** @param Closure(): (Visits&VisitCounts) $adapter */
    #[DataProvider('adapters')]
    public function testAFirstVisitIsNumber1(Closure $adapter): void
    {
        self::assertSame(1, $adapter()->count(TestName::of('ada')));
    }

    /** @param Closure(): (Visits&VisitCounts) $adapter */
    #[DataProvider('adapters')]
    public function testEachVisitIsTheNextNumber(Closure $adapter): void
    {
        $visits = $adapter();

        $ada = TestName::of('ada');

        self::assertSame([1, 2, 3], [$visits->count($ada), $visits->count($ada), $visits->count($ada)]);
    }

    /** @param Closure(): (Visits&VisitCounts) $adapter */
    #[DataProvider('adapters')]
    public function testEachNameIsCountedOnItsOwn(Closure $adapter): void
    {
        $visits = $adapter();
        $visits->count(TestName::of('ada'));
        $visits->count(TestName::of('ada'));

        self::assertSame([1, 3], [$visits->count(TestName::of('alan')), $visits->count(TestName::of('ada'))]);
    }

    /** @param Closure(): (Visits&VisitCounts) $adapter */
    #[DataProvider('adapters')]
    public function testNamesDifferingInCaseAreDifferentNames(Closure $adapter): void
    {
        $visits = $adapter();
        $visits->count(TestName::of('ada'));

        self::assertSame(1, $visits->count(TestName::of('Ada')));
    }

    /** @param Closure(): (Visits&VisitCounts) $adapter */
    #[DataProvider('adapters')]
    public function testTheReadModelReadsTheVisitsCounted(Closure $adapter): void
    {
        $visits = $adapter();
        $visits->count(TestName::of('ada'));
        $visits->count(TestName::of('ada'));

        self::assertEquals(new VisitCount('ada', 2), $visits->of(TestName::of('ada')));
        self::assertEquals(new VisitCount('alan', 0), $visits->of(TestName::of('alan')), 'never seen');
        self::assertEquals(new VisitCount('ada', 2), $visits->of(TestName::of('ada')), 'reading counts nothing');
    }

    /** @param Closure(): (Visits&VisitCounts) $adapter */
    #[DataProvider('adapters')]
    public function testEveryNameCountedIsKept(Closure $adapter): void
    {
        $visits = $adapter();
        $visits->count(TestName::of('ada'));
        $visits->count(TestName::of('alan'));
        $visits->count(TestName::of('grace'));

        self::assertSame(
            [1, 1, 1],
            [
                $visits->of(TestName::of('ada'))->visits,
                $visits->of(TestName::of('alan'))->visits,
                $visits->of(TestName::of('grace'))->visits,
            ],
        );
    }

    private static function file(): string
    {
        return self::$files[] = sys_get_temp_dir() . '/visits-' . bin2hex(random_bytes(6)) . '.json';
    }
}
