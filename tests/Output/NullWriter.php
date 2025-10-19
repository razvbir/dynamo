<?php

declare(strict_types=1);

namespace Test\Output;

use Output\WriterInterface;

final readonly class NullWriter implements WriterInterface
{
    public function write(string $data): int|false
    {
        return 0;
    }

    public function space(): int|false
    {
        return 0;
    }
}
