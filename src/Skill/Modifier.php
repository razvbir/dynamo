<?php

declare(strict_types=1);

namespace Skill;

final readonly class Modifier
{
    public function __construct(
        public int $strikes,
        public int $damageResistance,
    ) {
    }

    public static function default(): self
    {
        return new self(1, 0);
    }
}
