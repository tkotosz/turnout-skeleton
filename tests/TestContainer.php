<?php

declare(strict_types=1);

namespace App\Tests;

use App\Application\VisitsOf\ReadModel\VisitCounts;
use App\Domain\Visits;
use App\Infrastructure\InMemoryVisits;
use Tkotosz\Container\Container;
use Turnout\Kernel;
use Turnout\Trace\Traces;

/**
 * The application's own container (config/services.php, as the kernel boots it), with the
 * in-memory adapters in place of the real ones and no traces kept: what the application tests
 * (Behat calls `create()` for each scenario, behat.php) and the port tests run on. The read model
 * reads the same in-memory visits the use cases count, as the file's are in the application, so
 * no test reads the file.
 */
final class TestContainer
{
    private function __construct()
    {
    }

    public static function create(): Container
    {
        $visits = new InMemoryVisits();

        return Kernel::boot(dirname(__DIR__), [
            Visits::class => $visits,
            VisitCounts::class => $visits,
            Traces::class => null
        ])->container();
    }
}
