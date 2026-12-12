<?php

declare(strict_types=1);

namespace App\Application\VisitsOf\ReadModel;

use App\Domain\VisitorName;
use RuntimeException;

/**
 * The visits counted, as this use case reads them: its read model, implemented from the same store
 * the visits are counted in. The store can be down: that throws.
 */
interface VisitCounts
{
    /**
     * How many times this name has visited: 0 for a name never seen.
     *
     * @throws RuntimeException the store is down
     */
    public function of(VisitorName $name): VisitCount;
}
