<?php

declare(strict_types=1);

namespace App\Tests\Ports\Http;

use App\Application\VisitsOf\Data\WhoseVisits;
use App\Application\VisitsOf\ReadModel\VisitCount;
use App\Application\VisitsOf\VisitsOf;
use App\Domain\InvalidName;
use App\Presentation\Http\VisitsOf\VisitsOfEndpoint;
use App\Tests\TestContainer;
use LogicException;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ServerRequestInterface;
use Turnout\Pipeline\NotAccepted;
use Turnout\Pipelines;
use Turnout\Testing\Requests;
use Turnout\Testing\Responses;
use Turnout\Testing\StandIn;

/**
 * A port test: GET /visits/{name} run on requests, a stand-in in place of its use case. It checks
 * the endpoint's own work only: the route's name read into the command, each answer.
 */
final class VisitsOfEndpointTest extends TestCase
{
    public function testTheRoutesNameIsReadIntoTheCommand(): void
    {
        $visitsOf = StandIn::giving(new VisitCount('ada', 3));

        self::send(Requests::get('/visits/ada'), $visitsOf);

        self::assertEquals(new WhoseVisits('ada'), $visitsOf->received());
    }

    public function testTheCountIsAnswered200(): void
    {
        $answer = self::send(Requests::get('/visits/ada'), StandIn::giving(new VisitCount('ada', 3)));

        self::assertSame(200, Responses::status($answer));
        self::assertSame(['name' => 'ada', 'visits' => 3], Responses::json($answer));
    }

    public function testANameRefusedIsAProblemNamingTheField(): void
    {
        $answer = self::send(Requests::get('/visits/r2d2'), StandIn::giving(new InvalidName('r2d2')));

        self::assertSame(
            ['title' => 'Invalid name', 'status' => 422, 'errors' => ['name' => '1 to 50 letters']],
            Responses::problem($answer),
        );
    }

    public function testOtherRequestsAreNotThisEndpoints(): void
    {
        $visitsOf = StandIn::giving(new VisitCount('ada', 0));

        self::assertInstanceOf(NotAccepted::class, self::send(Requests::form('/visits/ada', []), $visitsOf));
        $this->expectException(LogicException::class);
        $visitsOf->received(); // the use case was never reached
    }

    private static function send(ServerRequestInterface $request, StandIn $visitsOf): mixed
    {
        return TestContainer::create()
            ->get(Pipelines::class)
            ->with([VisitsOf::class => $visitsOf])
            ->run(VisitsOfEndpoint::class, $request);
    }
}
