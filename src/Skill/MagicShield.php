<?php

declare(strict_types=1);

namespace Skill;

use Override;

final class MagicShield extends Skill
{
    protected const int LUCK = 20;

    #[Override]
    public function name(): string
    {
        return 'Magic shiled';
    }

    #[Override]
    public function apply(Modifier $modifier): Modifier
    {
        return new Modifier($modifier->strikes, max(50, $modifier->damageResistance));
    }
}
