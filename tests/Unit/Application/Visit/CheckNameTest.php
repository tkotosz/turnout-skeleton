<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\Visit;

use App\Application\Visit\Component\CheckName;
use App\Application\Visit\Data\Visitor;
use App\Domain\InvalidName;
use App\Tests\TestName;
use PHPUnit\Framework\TestCase;

/** The visit's name check: the visitor's name made a VisitorName (its rule is the value's, tested there). */
final class CheckNameTest extends TestCase
{
    public function testTheNameGivenIsMadeAVisitorNameOrRefused(): void
    {
        self::assertEquals(TestName::of('ada'), new CheckName()(new Visitor('ada')));
        self::assertEquals(new InvalidName('r2d2'), new CheckName()(new Visitor('r2d2')));
    }
}
