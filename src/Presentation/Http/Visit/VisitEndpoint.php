<?php

declare(strict_types=1);

namespace App\Presentation\Http\Visit;

use App\Application\Visit\Data\Visitor;
use App\Application\Visit\Visit;
use App\Presentation\Http\Answer\AnswerInvalidName;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Turnout\Http\Input\BadRequest;
use Turnout\Http\Input\MapRequest;
use Turnout\Http\Input\UnprocessableInput;
use Turnout\Http\Routing\Route;
use Turnout\Pipeline\BrokenPipe;
use Turnout\Pipeline\NotAccepted;
use Turnout\Pipeline\Pipeline;

/**
 * POST /visits: the visitor read from the request (a form, or JSON: `name`), the use case run,
 * the greeting answered with 201; a name refused with 422. It makes its pipeline (`__invoke()`),
 * its steps named by class; `Api` names it.
 */
final readonly class VisitEndpoint
{
    /** @return Pipeline<ServerRequestInterface, ResponseInterface, NotAccepted|BrokenPipe> every error it gives answered here: only "not this route" and exceptions leave it */
    public function __invoke(): Pipeline
    {
        return Pipeline::for(ServerRequestInterface::class, 'Visit endpoint')
            ->pipe(Route::post('/visits'))
            ->pipe(MapRequest::to(Visitor::class))
            ->pipe(Visit::class)
            ->pipe(RespondGreeting::class)
            ->pipeError(AnswerInvalidName::class)
            ->pipeError(UnprocessableInput::class)
            ->pipeError(BadRequest::class);
    }
}
