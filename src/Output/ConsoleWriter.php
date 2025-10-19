<?php

declare(strict_types=1);

namespace Output;

use SplFileObject;

final readonly class ConsoleWriter implements WriterInterface
{
    private SplFileObject $file;

    public function __construct()
    {
        $this->file = new SplFileObject('php://stdout', 'w');
    }

    public function write(string $data = ''): int|false
    {
        return $this->file->fwrite($data . PHP_EOL);
    }

    public function space(): int|false
    {
        return $this->file->fwrite(PHP_EOL);
    }
}
