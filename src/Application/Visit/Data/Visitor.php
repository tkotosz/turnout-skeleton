<?php

declare(strict_types=1);

namespace App\Application\Visit\Data;

use Tkotosz\NoThrow\NoThrow;

/** A visit as given, not checked yet: the visitor's name, empty when none was given. */
final readonly class Visitor
{
    #[NoThrow]
    public function __construct(public string $name = '')
    {
    }
}
