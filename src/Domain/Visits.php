<?php

declare(strict_types=1);

namespace App\Domain;

use RuntimeException;

/** Where visits are counted, by the visitor's name. It can be down, as a file or a database can: that throws. */
interface Visits
{
    /**
     * Counts a visit of this name and gives its number: 1 for the first.
     *
     * @param non-empty-string $name
     * @return int<1, max>
     * @throws RuntimeException the store is down
     */
    public function count(string $name): int;
}
