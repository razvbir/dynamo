<?php

declare(strict_types=1);

namespace Character;

use Character\Character;
use Override;

final class Beast extends Character
{
    protected const int MIN_HEALTH = 60;
    protected const int MAX_HEALTH = 90;

    protected const int MIN_STRENGTH = 60;
    protected const int MAX_STRENGTH = 90;

    protected const int MIN_DEFENCE = 40;
    protected const int MAX_DEFENCE = 60;

    protected const int MIN_SPEED = 40;
    protected const int MAX_SPEED = 60;

    protected const int MIN_LUCK = 25;
    protected const int MAX_LUCK = 40;

    public function __construct()
    {
        parent::__construct();
    }

    #[Override]
    public function name(): string
    {
        return 'Beast';
    }
}
