<?php

declare(strict_types=1);

namespace Test\Skill;

use ReflectionClass;
use Skill\Modifier;
use Skill\RapidStrike;
use Test\TestCase;

class RapidStrikeTest extends TestCase
{
    public function testAddsStrikes(): void
    {
        self::assertEquals(new Modifier(2, 0), new RapidStrike()->apply(Modifier::default()));
    }

    public function testHappens10PercentOfTheTime(): void
    {
        $luck = new ReflectionClass(RapidStrike::class)->getReflectionConstant('LUCK')->getValue();

        self::assertSame(10, $luck);
    }
}
