<?php

declare(strict_types=1);

use Character\Dynamo;
use Character\Beast;
use Output\ConsoleWriter;

srand(time());

spl_autoload_register(function (string $class) {
    require_once __DIR__ . DIRECTORY_SEPARATOR . str_replace('\\', DIRECTORY_SEPARATOR, $class) . '.php';
});

new Battle(new Dynamo(), new Beast(), new ConsoleWriter())->simulate();
