<?php

declare(strict_types=1);

namespace App\Presentation\Http;

use App\Presentation\Http\Visit\VisitEndpoint;
use App\Presentation\Http\VisitsOf\VisitsOfEndpoint;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Turnout\Application;
use Turnout\Http\NoSuchRoute;
use Turnout\Http\ServerError;
use Turnout\Pipeline\Pipeline;

/**
 * The whole application over HTTP: its endpoints (the first whose route takes the request answers
 * it; each runs a use case and answers every error its steps give), then what is left: a request
 * no route takes (404), and an exception (500).
 */
final readonly class Api implements Application
{
    /** @return Pipeline<ServerRequestInterface, ResponseInterface, never> */
    public function pipeline(): Pipeline
    {
        return Pipeline::for(ServerRequestInterface::class, 'My API')
            ->pipe(Pipeline::choose(
                VisitEndpoint::class,
                VisitsOfEndpoint::class,
            ))
            ->pipeError(NoSuchRoute::class)
            ->pipeError(ServerError::class);
    }
}
