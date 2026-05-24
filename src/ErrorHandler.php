<?php

declare(strict_types=1);

namespace App;

use BadMethodCallException;
use RuntimeException;
use InvalidArgumentException;

class ErrorHandler
{
    /**
     * Read and return the contents of a file while handling missing or unreadable files safely.
     */
    public function safeReadFile(string $filePath): string
    {
        if (!file_exists($filePath)) {
            throw new RuntimeException("The file does not exist: {$filePath}");
        }

        if (!is_readable($filePath)) {
            throw new RuntimeException("The file is not readable: {$filePath}");
        }

        $content = file_get_contents($filePath);
        
        if ($content === false) {
            throw new RuntimeException("Failed to read the contents of the file: {$filePath}");
        }

        return $content;
    }

    /**
     * Write text content to a file while reporting unwritable destinations safely.
     */
    public function safeWriteFile(string $filePath, string $content): int
    {
        // The @ operator suppresses PHP warnings if the path is unwritable, 
        // allowing our exception to handle it cleanly instead.
        $bytesWritten = @file_put_contents($filePath, $content);

        if ($bytesWritten === false) {
            throw new RuntimeException("Failed to write to the destination path: {$filePath}");
        }

        return $bytesWritten;
    }

    /**
     * Divide two numbers safely and reject division by zero.
     */
    public function safeDivide(int|float $dividend, int|float $divisor): float
    {
        if ($divisor == 0) {
            throw new RuntimeException("Division by zero is not allowed."); // Changed this line
        }

        return (float) ($dividend / $divisor);
    }
}
