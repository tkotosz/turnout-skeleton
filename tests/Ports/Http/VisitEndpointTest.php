<?php

declare(strict_types=1);

namespace App\Tests\Ports\Http;

use App\Domain\Visits;
use App\Infrastructure\InMemoryVisits;
use App\Presentation\Http\Visit\VisitEndpoint;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ServerRequestInterface;
use Tkotosz\Container\Container;
use Turnout\Pipeline\NotAccepted;
use Turnout\Testing\Requests;
use Turnout\Testing\Responses;

/**
 * A port test: the endpoint run on requests, the use case behind it as it is, on the in-memory
 * adapters. It checks the translation only: the request read into the command, the result and
 * each error answered. What the use case decides is the features' (features/visits.feature).
 */
final class VisitEndpointTest extends TestCase
{
    public function testAVisitFromAFormIsAnsweredWithTheGreeting(): void
    {
        $answer = self::send(Requests::form('/visits', ['name' => 'ada']));

        self::assertSame(201, Responses::status($answer));
        self::assertSame(['greeting' => 'Hello, ada! This is your 1st visit.', 'visit' => 1], Responses::json($answer));
    }

    public function testAVisitFromJsonToo(): void
    {
        self::assertSame(201, Responses::status(self::send(Requests::json('/visits', ['name' => 'ada']))));
    }

    public function testANameRefusedIsAProblemNamingTheField(): void
    {
        $problem = Responses::problem(self::send(Requests::form('/visits', ['name' => 'r2d2'])));

        self::assertSame(
            ['title' => 'Invalid name', 'status' => 422, 'errors' => ['name' => '1 to 50 letters']],
            $problem,
        );
    }

    public function testNoNameGivenIsRefusedTheSame(): void
    {
        self::assertSame(422, Responses::status(self::send(Requests::form('/visits', []))));
    }

    public function testOtherRequestsAreNotThisEndpoints(): void
    {
        self::assertInstanceOf(NotAccepted::class, self::send(Requests::get('/visits')));
        self::assertInstanceOf(NotAccepted::class, self::send(Requests::form('/elsewhere', ['name' => 'ada'])));
    }

    private static function send(ServerRequestInterface $request): mixed
    {
        $container = new Container([Visits::class => new InMemoryVisits()]);

        return new VisitEndpoint()()->resolve($container->get(...))($request);
    }
}
