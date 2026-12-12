<?php

declare(strict_types=1);

namespace App\Presentation\Http\VisitsOf;

use App\Application\VisitsOf\ReadModel\VisitCount;
use Psr\Http\Message\ResponseInterface;
use Turnout\Http\Respond;

/** 200: how many times the name has visited, `{"name": "ada", "visits": 3}`. */
final readonly class RespondVisitCount
{
    public function __construct(private Respond $respond)
    {
    }

    public function __invoke(VisitCount $count): ResponseInterface
    {
        return $this->respond->json(200, ['name' => $count->name, 'visits' => $count->visits]);
    }
}
