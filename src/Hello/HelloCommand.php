<?php

declare(strict_types=1);

namespace App\Hello;

use Turnout\Console\Command;
use Turnout\Console\Outcome;
use Turnout\Console\SomethingBroke;
use Turnout\Pipeline\Pipeline;

/** `app:hello [name]`: a greeting on the command line. It makes its pipeline (`__invoke()`), every error answered with an Outcome; `src/Cli.php` lists it. */
#[Command('app:hello', 'Greets someone')]
final readonly class HelloCommand
{
    /** @return Pipeline<HelloInput, Outcome, never> */
    public function __invoke(): Pipeline
    {
        return Pipeline::for(HelloInput::class, 'Hello command')
            ->pipe(Welcome::class)
            ->pipeError(SomethingBroke::class);
    }
}
