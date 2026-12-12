<?php

declare(strict_types=1);

namespace App\Tests\Ports\Http;

use App\Application\Visit\Data\Visitor;
use App\Application\Visit\Visit;
use App\Domain\Greeting;
use App\Domain\InvalidName;
use App\Presentation\Http\Visit\VisitEndpoint;
use App\Tests\TestContainer;
use App\Tests\TestName;
use LogicException;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ServerRequestInterface;
use Turnout\Pipeline\NotAccepted;
use Turnout\Pipelines;
use Turnout\Testing\Requests;
use Turnout\Testing\Responses;
use Turnout\Testing\StandIn;

/**
 * A port test: the endpoint run on requests, a stand-in in place of its use case (`StandIn`). It
 * checks the endpoint's own work only: the request read into the use case's command, and each
 * result and error answered, each reached by what the stand-in gives. What the use case decides
 * is the features' (features/visit.feature).
 */
final class VisitEndpointTest extends TestCase
{
    public function testAFormIsReadIntoTheVisitor(): void
    {
        $visit = StandIn::giving(new Greeting(TestName::of('ada'), 1));

        self::send(Requests::form('/visits', ['name' => 'ada']), $visit);

        self::assertEquals(new Visitor('ada'), $visit->received());
    }

    public function testJsonIsReadIntoTheVisitorToo(): void
    {
        $visit = StandIn::giving(new Greeting(TestName::of('ada'), 1));

        self::send(Requests::json('/visits', ['name' => 'ada']), $visit);

        self::assertEquals(new Visitor('ada'), $visit->received());
    }

    public function testNoNameGivenIsAnEmptyName(): void
    {
        $visit = StandIn::giving(new InvalidName(''));

        self::send(Requests::form('/visits', []), $visit);

        self::assertEquals(new Visitor(''), $visit->received());
    }

    public function testTheGreetingIsAnswered201(): void
    {
        $greeting = StandIn::giving(new Greeting(TestName::of('ada'), 3));

        $answer = self::send(Requests::form('/visits', ['name' => 'ada']), $greeting);

        self::assertSame(201, Responses::status($answer));
        self::assertSame(['greeting' => 'Hello, ada! This is your 3rd visit.', 'visit' => 3], Responses::json($answer));
    }

    public function testANameRefusedIsAProblemNamingTheField(): void
    {
        $answer = self::send(Requests::form('/visits', ['name' => 'r2d2']), StandIn::giving(new InvalidName('r2d2')));

        self::assertSame(
            ['title' => 'Invalid name', 'status' => 422, 'errors' => ['name' => '1 to 50 letters']],
            Responses::problem($answer),
        );
    }

    public function testOtherRequestsAreNotThisEndpoints(): void
    {
        $visit = StandIn::giving(new Greeting(TestName::of('ada'), 1));

        self::assertInstanceOf(NotAccepted::class, self::send(Requests::get('/visits'), $visit));
        self::assertInstanceOf(NotAccepted::class, self::send(Requests::form('/elsewhere', ['name' => 'ada']), $visit));
        $this->expectException(LogicException::class);
        $visit->received(); // the use case was never reached
    }

    private static function send(ServerRequestInterface $request, StandIn $visit): mixed
    {
        return TestContainer::create()
            ->get(Pipelines::class)
            ->with([Visit::class => $visit])
            ->run(VisitEndpoint::class, $request);
    }
}
