# Dynamo

![UML Diagram](diagram.png)

## Running from the CLI

I tested this only on Linux with PHP 8.4.13, feel free to use docker for any other operating system.

### Simulate the battle
The battle can be simulated with the following command: `php -f src/main.php`.

### Run tests
To run the tests use the following command: `php -f tests/run.php`

## Running with Docker

```
docker build -t dynamo .
docker run --rm dynamo
```

### Running tests with Docker

```
docker run --rm dynamo -f tests/run.php
```

## Output examples

### Battle
```
Dynamo (health: 96, strength: 75, defence: 46, speed: 42, luck: 24%)
Beast (health: 62, strength: 90, defence: 50, speed: 56, luck: 34%)

Round: 1

Attacker: Beast (health: 62, strength: 90, defence: 50, speed: 56, luck: 34%)
Defender: Dynamo (health: 96, strength: 75, defence: 46, speed: 42, luck: 24%)

Beast attacked and dealt 44 damage
Defender has 52 health left

Round: 2

Attacker: Dynamo (health: 52, strength: 75, defence: 46, speed: 42, luck: 24%)
Defender: Beast (health: 62, strength: 90, defence: 50, speed: 56, luck: 34%)

Dynamo tried to attack and missed
Defender has 62 health left

Round: 3

Attacker: Beast (health: 62, strength: 90, defence: 50, speed: 56, luck: 34%)
Defender: Dynamo (health: 52, strength: 75, defence: 46, speed: 42, luck: 24%)

Beast attacked and dealt 44 damage
Defender has 8 health left

Round: 4

Attacker: Dynamo (health: 8, strength: 75, defence: 46, speed: 42, luck: 24%)
Defender: Beast (health: 62, strength: 90, defence: 50, speed: 56, luck: 34%)

Dynamo attacked and dealt 25 damage
Defender has 37 health left

Round: 5

Attacker: Beast (health: 37, strength: 90, defence: 50, speed: 56, luck: 34%)
Defender: Dynamo (health: 8, strength: 75, defence: 46, speed: 42, luck: 24%)

Beast attacked and dealt 44 damage
The winner is Beast
```

### Tests
```
I've run 6 tests. 6 successful. 0 failed.

Successful assertions: 20
Failed assertions: 0
```
