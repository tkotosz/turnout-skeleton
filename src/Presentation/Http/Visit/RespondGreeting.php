<?php

declare(strict_types=1);

namespace App\Presentation\Http\Visit;

use App\Domain\Greeting;
use Psr\Http\Message\ResponseInterface;
use Turnout\Http\Respond;

/** 201: the visit counted, `{"greeting": "Hello, ada! This is your 3rd visit.", "visit": 3}`. */
final readonly class RespondGreeting
{
    public function __construct(private Respond $respond = new Respond())
    {
    }

    public function __invoke(Greeting $greeting): ResponseInterface
    {
        return $this->respond->json(201, ['greeting' => $greeting->text(), 'visit' => $greeting->visit]);
    }
}
