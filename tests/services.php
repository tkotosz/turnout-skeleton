<?php

declare(strict_types=1);

use App\Application\VisitsOf\ReadModel\VisitCounts;
use App\Domain\Visits;
use App\Infrastructure\InMemoryVisits;
use Turnout\Trace\Traces;

// The test container: what differs from config/services.php, laid over it. tests/TestContainer.php
// boots the application with these (the application tests and the port tests run on it), and so
// can `vendor/bin/turnout shell --services tests/services.php`.
return [
    // the visits in memory, in place of the file; the read model reads the same ones the use
    // cases count, as the file's are in the application
    Visits::class => InMemoryVisits::class,
    VisitCounts::class => InMemoryVisits::class,

    // no runs kept
    Traces::class => null,
];
