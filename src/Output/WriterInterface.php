<?php

declare(strict_types=1);

namespace Output;

interface WriterInterface
{
    public function write(string $data): int|false;
    public function space(): int|false;
}
