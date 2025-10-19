<?php

declare(strict_types=1);

use Character\Character;
use Character\Dynamo;
use Output\WriterInterface;
use Skill\Skill;

final class Battle
{
    private Character $winner;

    public function __construct(
        private Character $a,
        private Character $b,
        private WriterInterface $writer,
    ) {
    }

    public function simulate(): void
    {
        $this->writer->write($this->a->info());
        $this->writer->write($this->b->info());

        $attacker = $this->findAttacker();
        $defender = $this->a;
        if ($defender === $attacker) {
            $defender = $this->b;
        }

        $dynamo = null;
        if ($this->a instanceof Dynamo) {
            $dynamo = $this->a;
        } elseif ($this->b instanceof Dynamo) {
            $dynamo = $this->b;
        }

        foreach (range(1, 20) as $round) {
            $this->displayRoundHeading($round, $attacker, $defender);

            $damage = $attacker->tryToAttack($defender);
            if ($damage === false) {
                $this->writer->write("{$attacker->name()} tried to attack and missed");
            } else {
                $this->writer->write("{$attacker->name()} attacked and dealt {$damage} damage");
            }

            $usedSkills = [];
            if ($dynamo !== null) {
                $usedSkills = $dynamo->getUsedSkills();
            }

            if ($usedSkills !== []) {
                $this->writer->write(
                    'Dynamo used ' . implode(',', array_map(fn (Skill $s): string => $s->name(), $usedSkills))
                );
            }

            if ($defender->isDead()) {
                $this->winner = $attacker;
                break;
            }

            $this->writer->write("Defender has {$defender->getHealth()} health left");

            [$attacker, $defender] = [$defender, $attacker];
        }

        if (isset($this->winner)) {
            $this->announceWinner();
            return;
        }

        $this->winner = $attacker;
        if ($defender->getHealth() < $attacker->getHealth()) {
            $this->winner = $defender;
        }

        $this->announceWinner();
    }

    private function findAttacker(): Character
    {
        if ($this->a->speed > $this->b->speed) {
            return $this->a;
        }

        if ($this->a->speed < $this->b->speed) {
            return $this->b;
        }

        if ($this->a->luck > $this->b->luck) {
            return $this->a;
        }

        return $this->b;
    }

    private function displayRoundHeading(int $round, Character $attacker, Character $defender): void
    {
        $this->writer->space();
        $this->writer->write("Round: {$round}");
        $this->writer->space();
        $this->writer->write("Attacker: {$attacker->info()}");
        $this->writer->write("Defender: {$defender->info()}");
        $this->writer->space();
    }

    private function announceWinner(): void
    {
        $this->writer->write("The winner is {$this->winner->name()}");
    }
}
