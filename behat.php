<?php

declare(strict_types=1);

use App\Tests\Application\ApplicationContext;
use App\Tests\TestContainer;
use Behat\Config\Config;
use Behat\Config\Profile;
use Behat\Config\Suite;

// The application tests: the scenarios of features/, in the business's words, run through the
// use cases on the application's own container with the in-memory adapters (TestContainer, made
// anew for each scenario). Behat gives the context, and each step, the services they name by
// type (`autowire`). The ways in are tested with PHPUnit (tests/Ports/).
return new Config()->withProfile(
    new Profile('default')
        ->withSuite(
            new Suite('application', [
                'services' => TestContainer::class . '::create',
                'autowire' => true,
            ])
                ->withContexts(ApplicationContext::class),
        ),
);
