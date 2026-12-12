<?php

declare(strict_types=1);

namespace App\Application\VisitsOf\Component;

use App\Application\VisitsOf\Data\WhoseVisits;
use App\Domain\InvalidName;
use App\Domain\VisitorName;
use Tkotosz\NoThrow\NoThrow;

/** The name asked about, made a VisitorName: the same rule as a visit's, as it is the value's. */
final readonly class CheckName
{
    #[NoThrow]
    public function __invoke(WhoseVisits $asked): VisitorName|InvalidName
    {
        return VisitorName::from($asked->name);
    }
}
