<?php

declare(strict_types=1);

namespace App\Domain;

use Tkotosz\NoThrow\NoThrow;

/** A visitor greeted, told which visit this is: "Hello, ada! This is your 3rd visit." */
final readonly class Greeting
{
    /** @param int<1, max> $visit */
    #[NoThrow]
    public function __construct(public VisitorName $name, public int $visit)
    {
    }

    #[NoThrow]
    public function text(): string
    {
        return "Hello, {$this->name->asString()}! This is your " . self::ordinal($this->visit) . ' visit.';
    }

    /** 1st, 2nd, 3rd, 4th, ..., 11th, 12th, 13th, ..., 21st, 22nd, 23rd, ... */
    #[NoThrow]
    private static function ordinal(int $number): string
    {
        $suffix = match (true) {
            in_array($number % 100, [11, 12, 13], true) => 'th',
            $number % 10 === 1 => 'st',
            $number % 10 === 2 => 'nd',
            $number % 10 === 3 => 'rd',
            default => 'th',
        };

        return $number . $suffix;
    }
}
