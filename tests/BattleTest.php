<?php

declare(strict_types=1);

namespace Test;

use Battle;
use ReflectionClass;
use Test\Output\StubWriter;
use Test\TestCase;
use Test\Output\NullWriter;
use Test\Character\MockCharacter;

class BattleTest extends TestCase
{
    public function testAttackerIsFasterCharacter(): void
    {
        $writer = new NullWriter();
        $faster = new MockCharacter(speed: 85);
        $slower = new MockCharacter(speed: 80);

        $battle = new Battle($faster, $slower, $writer);
        $battleReflection = new ReflectionClass($battle);

        $findAttacker = $battleReflection->getMethod('findAttacker');
        $expectedAttacker = $findAttacker->invoke($battle);
        self::assertSame($expectedAttacker, $faster);

        $battle = new Battle($slower, $faster, $writer);
        $expectedAttacker = $findAttacker->invoke($battle);
        self::assertSame($expectedAttacker, $faster);
    }

    public function testAttackerIsTheLuckierCharacter(): void
    {
        $writer = new NullWriter();
        $lucky = new MockCharacter(luck: 80);
        $luckier = new MockCharacter(luck: 85);

        $battle = new Battle($lucky, $luckier, $writer);
        $battleReflection = new ReflectionClass($battle);

        $findAttacker = $battleReflection->getMethod('findAttacker');
        $expectedAttacker = $findAttacker->invoke($battle);

        self::assertSame($expectedAttacker, $luckier);
    }

    public function testBattleEndsWithAWinner(): void
    {
        $writer = new NullWriter();
        $a = new MockCharacter(strength: 60, defence: 55, luck: 30);
        $b = new MockCharacter(strength: 60, defence: 45, luck: 30);

        $battle = new Battle($a, $b, $writer);
        $battleReflection = new ReflectionClass($battle);

        $winnerReflection = $battleReflection->getProperty('winner');

        $battle->simulate();

        $winner = $winnerReflection->getValue($battle);
        $loser = $a;
        if ($winner === $loser) {
            $loser = $b;
        }

        self::assertTrue(isset($winner));
        self::assertTrue($winner->getHealth() > 0);
        self::assertTrue($winner === $a || $winner === $b);
        self::assertTrue($winner->getHealth() > $loser->getHealth());
    }

    public function testEventsAreWritten(): void
    {
        $writer = new StubWriter();

        new Battle(new MockCharacter(), new MockCharacter(), $writer)->simulate();
        $events = $writer->getMessages();

        self::assertTrue(count($events) > 0);
        self::assertTrue(array_find($events, fn(string $s): bool => strpos($s, 'Round: 1') !== false) !== null);
    }
}
