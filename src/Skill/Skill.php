<?php

declare(strict_types=1);

namespace Skill;

abstract class Skill
{
    protected const int LUCK = -1;

    public function happens(): bool
    {
        if (rand(1, 100) <= static::LUCK) {
            return true;
        }

        return false;
    }

    abstract public function name(): string;
    abstract public function apply(Modifier $modifier): Modifier;
}
