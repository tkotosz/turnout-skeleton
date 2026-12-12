<?php

declare(strict_types=1);

namespace App\Application\VisitsOf\ReadModel;

use Tkotosz\NoThrow\NoThrow;

/** A name and how many times it has visited, made for what the answer shows. */
final readonly class VisitCount
{
    /** @param int<0, max> $visits */
    #[NoThrow]
    public function __construct(public string $name, public int $visits)
    {
    }
}
