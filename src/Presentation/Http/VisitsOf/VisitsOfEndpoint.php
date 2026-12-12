<?php

declare(strict_types=1);

namespace App\Presentation\Http\VisitsOf;

use App\Application\VisitsOf\Data\WhoseVisits;
use App\Application\VisitsOf\VisitsOf;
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
 * GET /visits/{name}: the name read from the route, the use case run, how many visits answered
 * with 200 (none counted by asking); a name refused with 422, as a visit's is.
 */
final readonly class VisitsOfEndpoint
{
    /** @return Pipeline<ServerRequestInterface, ResponseInterface, NotAccepted|BrokenPipe> every error it gives answered here: only "not this route" and exceptions leave it */
    public function __invoke(): Pipeline
    {
        return Pipeline::for(ServerRequestInterface::class, 'Visits of endpoint')
            ->pipe(Route::get('/visits/{name}'))
            ->pipe(MapRequest::to(WhoseVisits::class))
            ->pipe(VisitsOf::class)
            ->pipe(RespondVisitCount::class)
            ->pipeError(AnswerInvalidName::class)
            ->pipeError(UnprocessableInput::class)
            ->pipeError(BadRequest::class);
    }
}
