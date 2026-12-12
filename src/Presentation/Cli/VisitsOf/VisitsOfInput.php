<?php

declare(strict_types=1);

namespace App\Presentation\Cli\VisitsOf;

use Symfony\Component\Console\Attribute\Argument;
use Tkotosz\NoThrow\NoThrow;

/** `app:visits <name>`, as an object: the constructor's parameters are the arguments and options. */
final readonly class VisitsOfInput
{
    #[NoThrow]
    public function __construct(
        #[Argument('Whose visits')] public string $name,
    ) {
    }
}
