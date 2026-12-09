<?php

declare(strict_types=1);

namespace App\Hello;

use Symfony\Component\Console\Attribute\Argument;

/** `app:hello [name]`, as an object: the constructor's parameters are the arguments and options. */
final readonly class HelloInput
{
    public function __construct(
        #[Argument('Who to greet')] public string $name = 'world',
    ) {
    }
}
