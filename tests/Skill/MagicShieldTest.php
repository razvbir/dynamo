<?php

declare(strict_types=1);

namespace Test\Skill;

use ReflectionClass;
use Skill\MagicShield;
use Skill\Modifier;
use Test\TestCase;

class MagicShieldTest extends TestCase
{
    public function testAddsDamageResistance(): void
    {
        self::assertEquals(new Modifier(1, 50), new MagicShield()->apply(Modifier::default()));
    }

    public function testHappens20PercentOfTheTime(): void
    {
        $luck = new ReflectionClass(MagicShield::class)->getReflectionConstant('LUCK')->getValue();

        self::assertSame(20, $luck);
    }
}
