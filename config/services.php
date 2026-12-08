<?php

declare(strict_types=1);

use App\Api;
use Turnout\Application;
use Turnout\Trace\Keep;
use Turnout\Trace\Traces;

// What the container can't build from a constructor alone: anything else is built by giving
// each constructor parameter what its type names.
return [
    // the application the kernel runs
    Application::class => Api::class,

    // every request's run kept, to replay in the viewer (vendor/bin/turnout view): its values left
    // out, 200 at most, the oldest removed first; Keep::Failures keeps the runs where something broke
    Traces::class => static fn (): Traces => new Traces(dirname(__DIR__) . '/var/traces', Keep::Every),
];
