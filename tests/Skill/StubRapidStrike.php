<?php

declare(strict_types=1);

namespace Test\Skill;

use Override;
use Skill\Modifier;
use Skill\Skill;

final class StubRapidStrike extends Skill
{
    protected const int LUCK = 100;

    #[Override]
    public function name(): string
    {
        return 'Rapid strike stub';
    }

    #[Override]
    public function apply(Modifier $modifier): Modifier
    {
        return new Modifier(max(2, $modifier->strikes), $modifier->damageResistance);
    }
}
