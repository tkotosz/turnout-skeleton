<?php

declare(strict_types=1);

namespace App\Presentation\Cli\Visit;

use App\Application\Visit\Data\Visitor;
use Tkotosz\NoThrow\NoThrow;

/** The command line read into the use case's command. */
final readonly class ToVisitor
{
    #[NoThrow]
    public function __invoke(VisitInput $input): Visitor
    {
        return new Visitor($input->name);
    }
}
