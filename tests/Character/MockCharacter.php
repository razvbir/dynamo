<?php

declare(strict_types=1);

namespace Test\Character;

use Character\Character;

class MockCharacter extends Character
{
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

    public function __construct(
        int $health = self::MAX_HEALTH,
        int $strength = self::MAX_STRENGTH,
        int $defence = self::MAX_DEFENCE,
        int $speed = self::MAX_SPEED,
        int $luck = self::MAX_LUCK,
    ) {
        $this->health = $health;
        $this->strength = $strength;
        $this->defence = $defence;
        $this->speed = $speed;
        $this->luck = $luck;
    }

    public function name(): string
    {
        return 'mock';
    }
}
