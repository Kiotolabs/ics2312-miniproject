<?php

declare(strict_types=1);

namespace App;

use RuntimeException;

class ErrorHandler
{
    /**
     * Read and return the contents of a file while handling missing or unreadable files safely.
     */
    public function safeReadFile(string $filePath): string
    {
        if (!file_exists($filePath)) {
            throw new RuntimeException("File not found: {$filePath}");
        }

        if (!is_readable($filePath)) {
            throw new RuntimeException("File is not readable: {$filePath}");
        }

        $contents = file_get_contents($filePath);
        if ($contents === false) {
            throw new RuntimeException("Failed to read file: {$filePath}");
        }

        return $contents;
    }

    /**
     * Write text content to a file while reporting unwritable destinations safely.
     */
    public function safeWriteFile(string $filePath, string $content): int
    {
        $bytes = @file_put_contents($filePath, $content);

        if ($bytes === false) {
            throw new RuntimeException("Failed to write to file: {$filePath}");
        }

        return $bytes;
    }

    /**
     * Divide two numbers safely and reject division by zero.
     */
    public function safeDivide(int|float $dividend, int|float $divisor): float
    {
        if ($divisor == 0) {
            throw new RuntimeException('Division by zero is not allowed.');
        }

        return (float) ($dividend / $divisor);
    }
}
