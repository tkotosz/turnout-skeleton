<?php

declare(strict_types=1);

use App\Tests\Application\ApplicationContext;
use Behat\Config\Config;
use Behat\Config\Profile;
use Behat\Config\Suite;

// The application tests: the scenarios of features/, in the business's words, run through the
// use cases with the adapters in memory. The ways in are tested with PHPUnit (tests/Ports/).
return new Config()->withProfile(
    new Profile('default')
        ->withSuite(
            new Suite('application')
                ->withContexts(ApplicationContext::class),
        ),
);
