<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain;

use App\Domain\Greeting;
use App\Tests\TestName;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * A unit test: one component, made with `new` and called. features/visit.feature shows the
 * ordinal rule through a few visits; every edge of it is here.
 */
final class GreetingTest extends TestCase
{
    /** @return iterable<string, array{int<1, max>, string}> */
    public static function visits(): iterable
    {
        foreach ([1 => '1st', 2 => '2nd', 3 => '3rd', 4 => '4th', 10 => '10th'] as $visit => $ordinal) {
            yield $ordinal => [$visit, $ordinal];
        }
        foreach ([11 => '11th', 12 => '12th', 13 => '13th', 111 => '111th', 112 => '112th'] as $visit => $ordinal) {
            yield "$ordinal, not ...st, ...nd, ...rd" => [$visit, $ordinal];
        }
        foreach ([21 => '21st', 22 => '22nd', 23 => '23rd', 101 => '101st', 1002 => '1002nd'] as $visit => $ordinal) {
            yield $ordinal => [$visit, $ordinal];
        }
    }

    /** @param int<1, max> $visit */
    #[DataProvider('visits')]
    public function testTheVisitIsNamedByItsOrdinal(int $visit, string $ordinal): void
    {
        self::assertSame("Hello, ada! This is your $ordinal visit.", new Greeting(TestName::of('ada'), $visit)->text());
    }
}
