<?php

declare(strict_types=1);

namespace Test\Character;

use Character\Character;
use Test\TestCase;
use UnexpectedValueException;

class CharacterTest extends TestCase
{
    public function testExceptionIsThrownForCharacterWithoutStats(): void
    {
        $e = null;
        try {
            $stubCharacter = new class extends Character {
                public function __construct()
                {
                    parent::__construct();
                }

                public function name(): string
                {
                    return 'stub';
                }
            };
        } catch (UnexpectedValueException $e) {}

        self::assertTrue($e instanceof UnexpectedValueException);
    }

    public function testExceptionIsThrownForCharacterWithoutHealthStats(): void
    {
        $e = null;
        try {
            $stubCharacter = new class extends Character {
                protected const int MIN_STRENGTH = 0;
                protected const int MAX_STRENGTH = 100;

                protected const int MIN_DEFENCE = 0;
                protected const int MAX_DEFENCE = 100;

                protected const int MIN_SPEED = 0;
                protected const int MAX_SPEED = 100;

                protected const int MIN_LUCK = 0;
                protected const int MAX_LUCK = 100;

                public function __construct()
                {
                    parent::__construct();
                }

                public function name(): string
                {
                    return 'stub';
                }
            };
        } catch (UnexpectedValueException $e) {}

        self::assertTrue($e instanceof UnexpectedValueException);
    }

    public function testNoExceptionThrownForCharacterWithAllStats(): void
    {
        $e = null;
        try {
            $stubCharacter = new class extends Character {
                protected const int MIN_HEALTH = 0;
                protected const int MAX_HEALTH = 100;

                protected const int MIN_STRENGTH = 0;
                protected const int MAX_STRENGTH = 100;

                protected const int MIN_DEFENCE = 0;
                protected const int MAX_DEFENCE = 100;

                protected const int MIN_SPEED = 0;
                protected const int MAX_SPEED = 100;

                protected const int MIN_LUCK = 0;
                protected const int MAX_LUCK = 100;

                public function __construct()
                {
                    parent::__construct();
                }

                public function name(): string
                {
                    return 'stub';
                }
            };
        } catch (UnexpectedValueException $e) {}

        self::assertSame(null, $e);
    }
}
