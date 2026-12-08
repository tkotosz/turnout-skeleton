<?php

declare(strict_types=1);

namespace App\Hello;

use Psr\Http\Message\ResponseInterface;
use Turnout\Http\Respond;
use Turnout\Http\Routing\Matched;

/** The greeting, as JSON: `{"greeting":"Hello, ada!"}`. */
final readonly class Greet
{
    public function __construct(private Respond $respond)
    {
    }

    /** @param Matched<array{name: non-empty-string}> $matched */
    public function __invoke(Matched $matched): ResponseInterface
    {
        return $this->respond->json(200, ['greeting' => "Hello, {$matched->params['name']}!"]);
    }
}
