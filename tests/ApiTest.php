<?php

declare(strict_types=1);

namespace App\Tests;

use App\Hello\Greet;
use Nyholm\Psr7\Factory\Psr17Factory;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;
use Turnout\Http\Respond;
use Turnout\Http\Routing\Matched;
use Turnout\Kernel;

/** Requests answered as the front controller has them answered: the project booted, no server needed. */
final class ApiTest extends TestCase
{
    public function testAGreetingForTheNameInThePath(): void
    {
        $response = self::get('/hello/ada');

        self::assertSame(
            [200, '{"greeting":"Hello, ada!"}'],
            [$response->getStatusCode(), (string) $response->getBody()],
        );
    }

    public function testAPathNoRouteTakesIsNotFound(): void
    {
        $response = self::get('/nowhere');

        self::assertSame(
            [404, '{"title":"Not Found","status":404}'],
            [$response->getStatusCode(), (string) $response->getBody()],
        );
    }

    public function testAStepIsTestedOnItsOwn(): void
    {
        $request = new Psr17Factory()->createServerRequest('GET', '/hello/alan');

        $response = new Greet(new Respond())(new Matched($request, 'GET /hello/{name}', ['name' => 'alan']));

        self::assertSame('{"greeting":"Hello, alan!"}', (string) $response->getBody());
    }

    private static function get(string $path): ResponseInterface
    {
        return Kernel::boot(dirname(__DIR__))->handle(new Psr17Factory()->createServerRequest('GET', $path));
    }
}
