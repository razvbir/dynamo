<?php

declare(strict_types=1);

namespace Test;

use Test\Exception\AssertionFailedException;

abstract class TestCase
{
    protected static int $successfulAssertions = 0;

    public static function getSuccessfulAssertions(): int
    {
        return static::$successfulAssertions;
    }

    public static function assertSame(mixed $expected, mixed $actual): void
    {
        if ($expected !== $actual) {
            static::throw();
        }

        static::$successfulAssertions++;
    }

    public static function assertEquals(mixed $expected, mixed $actual): void
    {
        if ($expected != $actual) {
            static::throw();
        }

        static::$successfulAssertions++;
    }

    public static function assertTrue(bool $true): void
    {
        if (true !== $true) {
            static::throw();
        }

        static::$successfulAssertions++;
    }

    private static function throw(int $index = 2): void
    {
        $backtrace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, $index + 1)[$index];
        $function = $backtrace['function'] ?? '';
        $class = $backtrace['class'] ?? '';

        throw new AssertionFailedException(
            "Assertion failed in {$class}::{$function}"
        );
    }
}
