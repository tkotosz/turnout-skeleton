<?php

declare(strict_types=1);

namespace App\Application\Visit\Component;

use App\Application\Visit\Data\Visitor;
use App\Application\Visit\Error\InvalidName;
use Tkotosz\NoThrow\NoThrow;

/** The visitor's name: 1 to 50 letters, of any alphabet. */
final readonly class CheckName
{
    /** @return non-empty-string|InvalidName */
    #[NoThrow]
    public function __invoke(Visitor $visitor): string|InvalidName
    {
        return $visitor->name !== '' && preg_match('/^\p{L}{1,50}\z/u', $visitor->name) === 1
            ? $visitor->name
            : new InvalidName($visitor->name);
    }
}
