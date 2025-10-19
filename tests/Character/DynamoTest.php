<?php

declare(strict_types=1);

namespace Test\Character;

use Character\Dynamo;
use ReflectionAttribute;
use ReflectionClass;
use Skill\MagicShield;
use Skill\RapidStrike;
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

        $attackingSkills = $dynamoReflection->getProperty('attakingSkills')->getValue($dynamo);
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
}
