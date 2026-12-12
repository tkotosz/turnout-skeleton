<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain;

use App\Domain\InvalidName;
use App\Domain\VisitorName;
use App\Tests\TestName;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/** A visitor's name: 1 to 50 letters, of any alphabet; anything else is refused, as a domain error. */
final class VisitorNameTest extends TestCase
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
    public function testANameOf1To50LettersIsOne(string $name): void
    {
        $visitorName = VisitorName::from($name);

        self::assertInstanceOf(VisitorName::class, $visitorName);
        self::assertSame($name, $visitorName->asString());
    }

    #[DataProvider('notNames')]
    public function testAnythingElseIsRefused(string $name): void
    {
        self::assertEquals(new InvalidName($name), VisitorName::from($name));
    }

    public function testNamesAreEqualByTheirLetters(): void
    {
        self::assertTrue(TestName::of('ada')->equals(TestName::of('ada')));
        self::assertFalse(TestName::of('ada')->equals(TestName::of('Ada')), 'case counts');
    }
}
