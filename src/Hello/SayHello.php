<?php

declare(strict_types=1);

namespace App\Hello;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Turnout\Http\Routing\Route;
use Turnout\Pipeline\BrokenPipe;
use Turnout\Pipeline\NotAccepted;
use Turnout\Pipeline\Pipeline;

/** GET /hello/{name}: a greeting for the name in the path. It makes its pipeline (`__invoke()`); the application lists it. */
final readonly class SayHello
{
    public function __construct(private Greet $greet)
    {
    }

    /** @return Pipeline<ServerRequestInterface, ResponseInterface, NotAccepted|BrokenPipe> */
    public function __invoke(): Pipeline
    {
        return Pipeline::for(ServerRequestInterface::class, 'Say hello')
            ->pipe(Route::get('/hello/{name}'))
            ->pipe($this->greet);
    }
}
