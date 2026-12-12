<?php

declare(strict_types=1);

namespace App\Presentation\Http\Answer;

use App\Domain\InvalidName;
use Psr\Http\Message\ResponseInterface;
use Turnout\Http\Respond;

/** 422: the name is not 1 to 50 letters, said in a problem (RFC 9457) with the field's error. */
final readonly class AnswerInvalidName
{
    public function __construct(private Respond $respond)
    {
    }

    public function __invoke(InvalidName $invalid): ResponseInterface
    {
        return $this->respond->problem(422, 'Invalid name', extensions: ['errors' => ['name' => '1 to 50 letters']]);
    }
}
