<?php

declare(strict_types=1);

namespace Skill;

use Override;

final class RapidStrike extends Skill
{
    protected const int LUCK = 10;

    #[Override]
    public function name(): string
    {
        return 'Rapid strike';
    }

    #[Override]
    public function apply(Modifier $modifier): Modifier
    {
        return new Modifier(max(2, $modifier->strikes), $modifier->damageResistance);
    }
}
