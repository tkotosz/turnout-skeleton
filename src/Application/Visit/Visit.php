<?php

declare(strict_types=1);

namespace App\Application\Visit;

use App\Application\Visit\Component\CheckName;
use App\Application\Visit\Component\CountVisit;
use App\Application\Visit\Data\Visitor;
use App\Application\Visit\Error\InvalidName;
use App\Domain\Greeting;
use Turnout\Pipeline\BrokenPipe;
use Turnout\Pipeline\Pipeline;

/**
 * The use case: someone visits, their name checked, the visit counted, a greeting given. It knows
 * no HTTP and no console: a command in (`Visitor`), a domain result or domain errors out.
 */
final readonly class Visit
{
    /** @return Pipeline<Visitor, Greeting, InvalidName|BrokenPipe> */
    public function __invoke(): Pipeline
    {
        return Pipeline::for(Visitor::class, 'Visit')
            ->pipe(CheckName::class)
            ->pipe(CountVisit::class);
    }
}
