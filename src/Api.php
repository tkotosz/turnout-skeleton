<?php

declare(strict_types=1);

namespace App;

use App\Hello\SayHello;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Turnout\Application;
use Turnout\Http\NoSuchRoute;
use Turnout\Http\ServerError;
use Turnout\Pipeline\Pipeline;

/** The whole application: its routes (the first that takes the request answers it), then the errors they give, answered. */
final readonly class Api implements Application
{
    public function __construct(private SayHello $sayHello)
    {
    }

    /** @return Pipeline<ServerRequestInterface, ResponseInterface, never> */
    public function pipeline(): Pipeline
    {
        return Pipeline::for(ServerRequestInterface::class, 'My API')
            ->pipe(Pipeline::choose(
                $this->sayHello->pipeline(),
            ))
            ->pipeError(new NoSuchRoute())
            ->pipeError(new ServerError());
    }
}
