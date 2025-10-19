<?php

declare(strict_types=1);

use Test\TestCase;
use Test\Exception\AssertionFailedException;

spl_autoload_register(function (string $class) {
    $classPath = str_replace('\\', DIRECTORY_SEPARATOR, $class) . '.php';

    $source = realpath('src' . DIRECTORY_SEPARATOR . $classPath);
    if ($source !== false) {
        require_once $source;
        return;
    }

    $testPath = substr_replace($classPath, 'tests', 0, 4);
    require_once $testPath;
});

function getTestsFromDirectory(string $directory = __DIR__): array
{
    $tests = [];
    foreach (new DirectoryIterator($directory) as $fileInfo) {
        if ($fileInfo->isDot()) {
            continue;
        }

        if ($fileInfo->isDir()) {
            $tests = [...$tests, ...getTestsFromDirectory($fileInfo->getRealPath())];
            continue;
        }

        $path = str_replace(
            [__DIR__ . DIRECTORY_SEPARATOR, '.php', DIRECTORY_SEPARATOR],
            ['', '', '\\'],
            $fileInfo->getRealPath()
        );

        if (!str_ends_with($path, 'Test')) {
            continue;
        }

        $tests[] = "Test\\{$path}";
    }

    return $tests;
}


$failedAssertions = [];
$failedTests = 0;
$tests = array_map(fn (string $f): TestCase => new $f, getTestsFromDirectory());
foreach ($tests as $test) {
    $reflection = new ReflectionClass($test);

    $allMethods = $reflection->getMethods(ReflectionMethod::IS_PUBLIC);
    $testMethods = array_filter($allMethods, fn (ReflectionMethod $m): bool => str_starts_with($m->getName(), 'test'));

    $failed = false;
    foreach ($testMethods as $method) {
        try {
            $method->invoke($test);
        } catch (AssertionFailedException $e) {
            $failedAssertions[] = $e->getMessage();
            $failed = true;
        }
    }
    if ($failed) {
        $failedTests++;
    }
}

$nrTests = count($tests);
$successfulTests = $nrTests - $failedTests;

echo "I've run {$nrTests} tests. {$successfulTests} successful. {$failedTests} failed." . PHP_EOL;
echo PHP_EOL . 'Successful assertions: ' . TestCase::getSuccessfulAssertions() . PHP_EOL;
echo 'Failed assertions: ' . count($failedAssertions) . PHP_EOL;

if ($failedAssertions !== []) {
    echo PHP_EOL . 'FAILED:' . PHP_EOL;
    echo PHP_EOL;
    foreach ($failedAssertions as $assertion) {
        echo $assertion . PHP_EOL;
    }
    echo PHP_EOL;
}
