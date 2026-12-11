<?php

declare(strict_types=1);

namespace App\Application\Visit\Component;

use App\Domain\Greeting;
use App\Domain\Visits;

/** The visit counted, and the visitor greeted with its number. The store can be down: that throws. */
final readonly class CountVisit
{
    public function __construct(private Visits $visits)
    {
    }

    /** @param non-empty-string $name */
    public function __invoke(string $name): Greeting
    {
        return new Greeting($name, $this->visits->count($name));
    }
}
