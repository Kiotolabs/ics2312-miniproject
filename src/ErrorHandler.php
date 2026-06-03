<?php

declare(strict_types=1);

namespace App;

use RuntimeException;

class ErrorHandler
{
    /**
     * Read a file and return its contents as a string.
     * Throws RuntimeException if the file does not exist or cannot be read.
     */
    public function safeReadFile(string $filePath): string
    {
        if (!file_exists($filePath)) {
            throw new RuntimeException("File not found: {$filePath}");
        }

        $contents = file_get_contents($filePath);

        if ($contents === false) {
            throw new RuntimeException("Failed to read file: {$filePath}");
        }

        return $contents;
    }

    /**
     * Write content to a file and return the number of bytes written.
     * Throws RuntimeException if the file cannot be written.
     */
    public function safeWriteFile(string $filePath, string $content): int
    {
        $bytes = file_put_contents($filePath, $content);

        if ($bytes === false) {
            throw new RuntimeException("Failed to write to file: {$filePath}");
        }

        return $bytes;
    }

    /**
     * Divide two numbers and return the result as a float.
     * Throws RuntimeException if the divisor is zero.
     */
    public function safeDivide(int|float $dividend, int|float $divisor): float
    {
        if ($divisor == 0) {
            throw new RuntimeException('Division by zero is not allowed.');
        }

        return (float) ($dividend / $divisor);
    }
}