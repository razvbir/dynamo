<?php

declare(strict_types=1);

namespace Character;

use UnexpectedValueException;

abstract class Character
{
    protected int $health;
    protected const int MIN_HEALTH = -1;
    protected const int MAX_HEALTH = -1;

    public readonly int $strength;
    protected const int MIN_STRENGTH = -1;
    protected const int MAX_STRENGTH = -1;

    public readonly int $defence;
    protected const int MIN_DEFENCE = -1;
    protected const int MAX_DEFENCE = -1;

    public readonly int $speed;
    protected const int MIN_SPEED = -1;
    protected const int MAX_SPEED = -1;

    public readonly int $luck;
    protected const int MIN_LUCK = -1;
    protected const int MAX_LUCK = -1;

    protected function __construct()
    {
        $constants = [
            static::MIN_HEALTH, static::MAX_HEALTH,
            static::MIN_STRENGTH, static::MAX_STRENGTH,
            static::MIN_DEFENCE, static::MAX_DEFENCE,
            static::MIN_SPEED, static::MAX_SPEED,
            static::MIN_LUCK, static::MAX_LUCK
        ];

        if (in_array(-1, $constants, true)) {
            throw new UnexpectedValueException('Character has at least one undefined stat');
        }

        $this->health = rand(static::MIN_HEALTH, static::MAX_HEALTH);
        $this->strength = rand(static::MIN_STRENGTH, static::MAX_STRENGTH);
        $this->defence = rand(static::MIN_DEFENCE, static::MAX_DEFENCE);
        $this->speed = rand(static::MIN_SPEED, static::MAX_SPEED);
        $this->luck = rand(static::MIN_LUCK, static::MAX_LUCK);
    }

    abstract public function name(): string;

    public function info(): string
    {
        return sprintf(
            '%s (health: %d, strength: %d, defence: %d, speed: %d, luck: %d%%)',
            $this->name(),
            $this->health,
            $this->strength,
            $this->defence,
            $this->speed,
            $this->luck
        );
    }

    public function tryToAttack(Character $defender): false|int
    {
        $luck = rand(1, 100);
        if ($luck <= $defender->luck) {
            return false;
        }

        return $this->attack($defender);
    }

    public function defend(Character $attacker): int
    {
        $damage = $this->getAttackerDamage($attacker);
        assert($damage > 0);

        assert($this->health > 0);
        $this->health -= $damage;

        return $damage;
    }

    public function isDead(): bool
    {
        return $this->health <= 0;
    }

    public function getHealth(): int
    {
        return $this->health;
    }

    public function getAttackerDamage(Character $attacker): int
    {
        return $attacker->strength - $this->defence;
    }

    protected function attack(Character $defender): int
    {
        return $defender->defend($this);
    }
}
