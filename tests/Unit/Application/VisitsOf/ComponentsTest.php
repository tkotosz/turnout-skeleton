<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\VisitsOf;

use App\Application\VisitsOf\Component\CheckName;
use App\Application\VisitsOf\Component\FindVisitCount;
use App\Application\VisitsOf\Data\WhoseVisits;
use App\Application\VisitsOf\ReadModel\VisitCount;
use App\Domain\InvalidName;
use App\Infrastructure\InMemoryVisits;
use App\Tests\TestName;
use PHPUnit\Framework\TestCase;

/** The components of VisitsOf, each on its own. */
final class ComponentsTest extends TestCase
{
    public function testTheNameAskedAboutIsMadeAVisitorNameOrRefused(): void
    {
        self::assertEquals(TestName::of('ada'), new CheckName()(new WhoseVisits('ada')));
        self::assertEquals(new InvalidName(''), new CheckName()(new WhoseVisits()));
    }

    public function testTheCountIsReadFromTheReadModel(): void
    {
        $visits = new InMemoryVisits();
        $visits->count(TestName::of('ada'));

        self::assertEquals(new VisitCount('ada', 1), new FindVisitCount($visits)(TestName::of('ada')));
        self::assertEquals(new VisitCount('alan', 0), new FindVisitCount($visits)(TestName::of('alan')));
    }
}
