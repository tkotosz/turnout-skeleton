<?php

declare(strict_types=1);

namespace App\Tests;

use App\Domain\Visits;
use App\Infrastructure\InMemoryVisits;
use Tkotosz\Container\Container;
use Turnout\Kernel;
use Turnout\Trace\Traces;

/**
 * The application's own container (config/services.php, as the kernel boots it), with the
 * in-memory adapters in place of the real ones and no traces kept: what the application tests
 * (Behat calls `create()` for each scenario, behat.php) and the port tests run on.
 */
final class TestContainer
{
    private function __construct()
    {
    }

    public static function create(): Container
    {
        return Kernel::boot(dirname(__DIR__), [
            Visits::class => new InMemoryVisits(),
            Traces::class => null,
        ])->container();
    }
}
