<?php

declare(strict_types=1);

namespace Test\Character;

use Character\Dynamo;
use ReflectionAttribute;
use ReflectionClass;
use Skill\MagicShield;
use Skill\RapidStrike;
use Test\Character\MockCharacter;
use Test\Skill\StubRapidStrike;
use Test\Skill\StubMagicShield;
use Test\TestCase;

class DynamoTest extends TestCase
{
    public function testNameIsDynamo(): void
    {
        self::assertSame('Dynamo', new Dynamo()->name());
    }

    public function testAttackingSkills(): void
    {
        $dynamo = new Dynamo();
        $dynamoReflection = new ReflectionClass($dynamo);

        $attackingSkills = $dynamoReflection->getProperty('attackingSkills')->getValue($dynamo);
        self::assertTrue($attackingSkills[0] instanceof RapidStrike);
    }

    public function testDefensiveSkills(): void
    {
        $dynamo = new Dynamo();
        $dynamoReflection = new ReflectionClass($dynamo);

        $defensiveSkills = $dynamoReflection->getProperty('defendingSkills')->getValue($dynamo);
        self::assertTrue($defensiveSkills[0] instanceof MagicShield);
    }

    public function testAttackIsOverriden(): void
    {
        $dynamo = new Dynamo();
        $dynamoReflection = new ReflectionClass($dynamo);

        $attributes = $dynamoReflection->getMethod('attack')->getAttributes();
        self::assertTrue(
            array_filter($attributes, fn (ReflectionAttribute $a): bool => $a->getName() === 'Override') !== []
        );
    }

    public function testDefendIsOverriden(): void
    {
        $dynamo = new Dynamo();
        $dynamoReflection = new ReflectionClass($dynamo);

        $attributes = $dynamoReflection->getMethod('defend')->getAttributes();
        self::assertTrue(
            array_filter($attributes, fn (ReflectionAttribute $a): bool => $a->getName() === 'Override') !== []
        );
    }

    public function testCanUseRapidStrike(): void
    {
        $dynamo = new Dynamo();
        $mockCharacter = new MockCharacter(defence: 50);
        $rapidStrike = new StubRapidStrike();

        $dynamoReflection = new ReflectionClass($dynamo);
        $dynamoReflection->getProperty('attackingSkills')->setValue($dynamo, [$rapidStrike]);

        $attack = $dynamoReflection->getMethod('attack');
        $attack->invoke($dynamo, $mockCharacter);

        self::assertTrue(in_array($rapidStrike, $dynamo->getUsedSkills(), true));
    }

    public function testCanUseMagicShield(): void
    {
        $dynamo = new Dynamo();
        $mockCharacter = new MockCharacter(defence: 50);
        $magicShield = new StubMagicShield();

        $dynamoReflection = new ReflectionClass($dynamo);
        $dynamoReflection->getProperty('attackingSkills')->setValue($dynamo, [$magicShield]);

        $attack = $dynamoReflection->getMethod('attack');
        $attack->invoke($dynamo, $mockCharacter);

        self::assertTrue(in_array($magicShield, $dynamo->getUsedSkills(), true));
    }
}
