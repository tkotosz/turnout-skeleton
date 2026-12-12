<?php

declare(strict_types=1);

namespace App\Presentation\Cli\Visit;

use Symfony\Component\Console\Attribute\Argument;
use Tkotosz\NoThrow\NoThrow;

/** `app:visit <name>`, as an object: the constructor's parameters are the arguments and options. */
final readonly class VisitInput
{
    #[NoThrow]
    public function __construct(
        #[Argument('Who visits')] public string $name,
    ) {
    }
}
