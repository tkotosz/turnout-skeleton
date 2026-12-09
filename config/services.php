<?php

declare(strict_types=1);

use App\Api;
use App\Cli;
use Turnout\Application;
use Turnout\Console\Commands;
use Turnout\Trace\Keep;
use Turnout\Trace\Traces;

// What autowiring can't handle: every other class is created from its constructor.
return [
    // the application the kernel runs, and the console commands vendor/bin/turnout lists
    Application::class => Api::class,
    Commands::class => Cli::class,

    // every request's (and command's) run kept, to replay in the viewer (vendor/bin/turnout view), its values
    // with secrets masked (fine in development; in production, Keep::Failures and no values), 200
    // at most, the oldest removed first; files given relative to the project
    Traces::class => static fn (): Traces => new Traces(dirname(__DIR__) . '/var/traces', Keep::Every, values: true, root: dirname(__DIR__)),
];
