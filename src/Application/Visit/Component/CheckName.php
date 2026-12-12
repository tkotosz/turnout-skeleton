<?php

declare(strict_types=1);

namespace App\Application\Visit\Component;

use App\Application\Visit\Data\Visitor;
use App\Domain\InvalidName;
use App\Domain\VisitorName;
use Tkotosz\NoThrow\NoThrow;

/** The visitor's name, made a VisitorName: the rule is the value's (1 to 50 letters). */
final readonly class CheckName
{
    #[NoThrow]
    public function __invoke(Visitor $visitor): VisitorName|InvalidName
    {
        return VisitorName::from($visitor->name);
    }
}
