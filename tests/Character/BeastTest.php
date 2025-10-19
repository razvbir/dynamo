<?php

declare(strict_types=1);

namespace Test\Character;

use Character\Beast;
use Test\TestCase;

class BeastTest extends TestCase
{
    public function testNameIsBeast(): void
    {
        self::assertSame('Beast', new Beast()->name());
    }
}
