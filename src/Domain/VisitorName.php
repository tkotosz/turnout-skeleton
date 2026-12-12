<?php

declare(strict_types=1);

namespace App\Domain;

use Tkotosz\NoThrow\NoThrow;

/**
 * A visitor's name: 1 to 50 letters, of any alphabet. There is no other kind: `from()` gives one,
 * or says why not (a domain error, not an exception), so whatever holds a VisitorName holds a
 * valid one.
 */
final readonly class VisitorName
{
    /** @param non-empty-string $name */
    #[NoThrow]
    private function __construct(private string $name)
    {
    }

    #[NoThrow]
    public static function from(string $name): self|InvalidName
    {
        // PHP's own preg_match(), not Safe's: its false (a name that is not UTF-8) is an answer
        // here, no letters to read, where Safe's would throw and fail the request
        // @phpstan-ignore theCodingMachineSafe.function
        return $name !== '' && preg_match('/^\p{L}{1,50}\z/u', $name) === 1 ? new self($name) : new InvalidName($name);
    }

    /** @return non-empty-string */
    #[NoThrow]
    public function asString(): string
    {
        return $this->name;
    }

    #[NoThrow]
    public function equals(self $other): bool
    {
        return $this->name === $other->name;
    }
}
