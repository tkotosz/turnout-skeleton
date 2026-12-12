<?php

declare(strict_types=1);

namespace App\Domain;

use Tkotosz\NoThrow\NoThrow;
use Turnout\Pipeline\DomainError;

/** The name given is not 1 to 50 letters: no VisitorName can be made of it. */
final readonly class InvalidName implements DomainError
{
    #[NoThrow]
    public function __construct(public string $name)
    {
    }
}
