<?php

declare(strict_types=1);

namespace Test\Output;

use Output\WriterInterface;

final class StubWriter implements WriterInterface
{
    private array $messages = [];

    public function write(string $data = ''): int|false
    {
        $this->messages[] = $data;
        return 1;
    }

    public function space(): int|false
    {
        return $this->write();
    }

    public function getMessages(): array
    {
        return $this->messages;
    }
}
