<?php

declare(strict_types=1);

namespace App\Application\VisitsOf\Data;

use Tkotosz\NoThrow\NoThrow;

/** Whose visits are asked for, not checked yet: a name. */
final readonly class WhoseVisits
{
    #[NoThrow]
    public function __construct(public string $name = '')
    {
    }
}
