<?php

declare(strict_types=1);

namespace Test\Skill;

use Override;
use Skill\Modifier;
use Skill\Skill;

final class StubMagicShield extends Skill
{
    protected const int LUCK = 100;

    #[Override]
    public function name(): string
    {
        return 'Magic shield stub';
    }

    #[Override]
    public function apply(Modifier $modifier): Modifier
    {
        return new Modifier($modifier->strikes, max(50, $modifier->damageResistance));
    }
}
