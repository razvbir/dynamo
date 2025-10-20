<?php

declare(strict_types=1);

namespace Character;

use Character\Character;
use Override;
use Skill\MagicShield;
use Skill\Modifier;
use Skill\RapidStrike;

final class Dynamo extends Character
{
    protected const int MIN_HEALTH = 70;
    protected const int MAX_HEALTH = 100;

    protected const int MIN_STRENGTH = 70;
    protected const int MAX_STRENGTH = 80;

    protected const int MIN_DEFENCE = 45;
    protected const int MAX_DEFENCE = 55;

    protected const int MIN_SPEED = 40;
    protected const int MAX_SPEED = 50;

    protected const int MIN_LUCK = 10;
    protected const int MAX_LUCK = 30;

    private Modifier $modifier;

    /** @var \Skill\Skill[] */
    private array $attackingSkills = [];
    /** @var \Skill\Skill[] */
    private array $defendingSkills = [];
    /** @var \Skill\Skill[] */
    private array $usedSkills = [];

    public function __construct()
    {
        parent::__construct();

        $this->modifier = Modifier::default();

        $this->attackingSkills = [
            new RapidStrike(),
        ];
        $this->defendingSkills = [
            new MagicShield(),
        ];
    }

    #[Override]
    public function name(): string
    {
        return 'Dynamo';
    }

    /**
     * @return \Skill\Skill[]
     */
    public function getUsedSkills(): array
    {
        return $this->usedSkills;
    }

    #[Override]
    public function getAttackerDamage(Character $attacker): int
    {
        $originalDamage = parent::getAttackerDamage($attacker);
        return (int) floor($originalDamage * (1 - $this->modifier->damageResistance / 100.0));
    }

    #[Override]
    public function defend(Character $attacker): int
    {
        $this->usedSkills = [];
        foreach ($this->defendingSkills as $skill) {
            if ($skill->happens()) {
                $this->modifier = $skill->apply($this->modifier);
                $this->usedSkills[] = $skill;
            }
        }

        $damage = parent::defend($attacker);
        $this->modifier = Modifier::default();

        return $damage;
    }

    #[Override]
    protected function attack(Character $defender): int
    {
        $this->usedSkills = [];
        foreach ($this->attackingSkills as $skill) {
            if ($skill->happens()) {
                $this->modifier = $skill->apply($this->modifier);
                $this->usedSkills[] = $skill;
            }
        }

        $damage = $this->modifier->strikes * parent::attack($defender);
        $this->modifier = Modifier::default();

        return $damage;
    }
}
