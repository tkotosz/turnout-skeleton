<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\Visit;

use App\Application\Visit\Component\CheckName;
use App\Application\Visit\Data\Visitor;
use App\Application\Visit\Error\InvalidName;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/** A unit test: the name check's edges, below what features/visits.feature shows. */
final class CheckNameTest extends TestCase
{
    /** @return iterable<string, array{string}> */
    public static function names(): iterable
    {
        yield 'one letter' => ['a'];
        yield '50 letters' => [str_repeat('a', 50)];
        yield 'letters of another alphabet' => ['Ádám'];
    }

    /** @return iterable<string, array{string}> */
    public static function notNames(): iterable
    {
        yield 'nothing' => [''];
        yield '51 letters' => [str_repeat('a', 51)];
        yield 'a space' => ['ada lovelace'];
        yield 'a digit' => ['r2d2'];
        yield 'a line break after it' => ["ada\n"];
        yield 'not UTF-8' => ["ad\xC3"];
    }

    #[DataProvider('names')]
    public function testANameOf1To50LettersIsKept(string $name): void
    {
        self::assertSame($name, new CheckName()(new Visitor($name)));
    }

    #[DataProvider('notNames')]
    public function testAnythingElseIsRefused(string $name): void
    {
        self::assertEquals(new InvalidName($name), new CheckName()(new Visitor($name)));
    }
}
