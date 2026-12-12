<?php

declare(strict_types=1);

namespace App\Tests;

use App\Domain\InvalidName;
use App\Domain\VisitorName;
use LogicException;

/** A visitor's name for a test, from one the test knows is valid. */
final class TestName
{
    private function __construct()
    {
    }

    /** @throws LogicException the name is not valid: a mistake in the test */
    public static function of(string $name): VisitorName
    {
        $visitorName = VisitorName::from($name);
        if ($visitorName instanceof InvalidName) {
            throw new LogicException("The test name \"$name\" is not valid.");
        }

        return $visitorName;
    }
}
