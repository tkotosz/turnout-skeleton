<?php

declare(strict_types=1);

use App\Application\VisitsOf\ReadModel\VisitCounts;
use App\Domain\Visits;
use App\Infrastructure\FileVisits;
use App\Presentation\Cli\Cli;
use App\Presentation\Http\Api;
use Psr\Log\LoggerInterface;
use Tkotosz\Container\Container;
use Turnout\Application;
use Turnout\Console\Commands;
use Turnout\Environment;
use Turnout\Log\StreamLogger;
use Turnout\Trace\Keep;
use Turnout\Trace\Traces;

// What autowiring can't handle: every other class is created from its constructor.
return [
    // the application the kernel runs, and the console commands vendor/bin/turnout lists
    Application::class => Api::class,
    Commands::class => Cli::class,

    // where visits are counted: a JSON file, VISITS_FILE (.env: var/visits.json), relative to the
    // project unless absolute (the application tests use InMemoryVisits instead); read from the
    // same file by VisitsOf, through its read model
    FileVisits::class => static function (Container $c): FileVisits {
        $file = $c->get(Environment::class)->variable('VISITS_FILE') ?? 'var/visits.json';

        return new FileVisits(str_starts_with($file, '/') ? $file : dirname(__DIR__) . "/$file");
    },
    Visits::class => FileVisits::class,
    VisitCounts::class => FileVisits::class,

    // the runs of requests and commands kept, to replay in the viewer (vendor/bin/turnout view):
    // in development (APP_ENV=dev, .env) every run, its values with secrets masked; elsewhere
    // the failed runs only, without values. 200 at most, the oldest removed first; files given
    // relative to the project
    Traces::class => static fn (Container $c): Traces => $c->get(Environment::class)->isDevelopment()
        ? new Traces(dirname(__DIR__) . '/var/traces', Keep::Every, values: true, root: dirname(__DIR__))
        : new Traces(dirname(__DIR__) . '/var/traces', Keep::Failures, root: dirname(__DIR__)),

    // what breaks, logged: a line on the error output (any PSR-3 logger does, Monolog for one)
    LoggerInterface::class => static fn (): LoggerInterface => new StreamLogger(),
];
