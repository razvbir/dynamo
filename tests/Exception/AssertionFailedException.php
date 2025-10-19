<?php

declare(strict_types=1);

namespace Test\Exception;

use Exception;

final class AssertionFailedException extends Exception
{
    public function __construct(string $message = 'Assertion failed')
    {
        parent::__construct($message);
    }
}
