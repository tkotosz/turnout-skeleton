<?php

declare(strict_types=1);

namespace App\Presentation\Cli\VisitsOf;

use App\Application\VisitsOf\ReadModel\VisitCount;
use Tkotosz\NoThrow\NoThrow;
use Turnout\Console\Outcome;

/** How many visits, as a line: `ada has visited 3 times.` */
final readonly class SayVisitCount
{
    #[NoThrow]
    public function __invoke(VisitCount $count): Outcome
    {
        return Outcome::text(sprintf(
            '%s has visited %d %s.',
            $count->name,
            $count->visits,
            $count->visits === 1 ? 'time' : 'times',
        ));
    }
}
