<?php

declare(strict_types=1);

namespace App\Presentation\Cli\VisitsOf;

use App\Application\VisitsOf\Data\WhoseVisits;
use Tkotosz\NoThrow\NoThrow;

/** The command line read into the use case's command. */
final readonly class ToWhoseVisits
{
    #[NoThrow]
    public function __invoke(VisitsOfInput $input): WhoseVisits
    {
        return new WhoseVisits($input->name);
    }
}
