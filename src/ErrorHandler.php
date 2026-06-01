<?php

declare(strict_types=1);

/**
 * Author: Declan Munene
 * Reg No: ENE212-0061/2023
 */

namespace App;

use RuntimeException;

class ErrorHandler
{
    /**
     * Read and return the contents of a file while handling missing or unreadable files safely.
     *
     * @param string $filePath Absolute or relative path to the file to read.
     *
     * @return string File contents.
     */
    public function safeReadFile(string $filePath): string
    {
        if (!file_exists($filePath)) {
            throw new RuntimeException(
                sprintf('File does not exist: %s', $filePath)
            );
        }

        if (!is_readable($filePath)) {
            throw new RuntimeException(
                sprintf('File is not readable: %s', $filePath)
            );
        }

        $contents = file_get_contents($filePath);

        if ($contents === false) {
            throw new RuntimeException(
                sprintf('Failed to read file: %s', $filePath)
            );
        }

        return $contents;
    }

    /**
     * Write text content to a file while reporting unwritable destinations safely.
     *
     * @param string $filePath Absolute or relative path to the file to write.
     * @param string $content Content to be written to the file.
     *
     * @return int Number of bytes written.
     */
    public function safeWriteFile(string $filePath, string $content): int
    {
        $bytesWritten = file_put_contents($filePath, $content);

        if ($bytesWritten === false) {
            throw new RuntimeException(
                sprintf('Unable to write to file: %s', $filePath)
            );
        }

        return $bytesWritten;
    }

    /**
     * Divide two numbers safely and reject division by zero.
     *
     * @param int|float $dividend Number being divided.
     * @param int|float $divisor Number to divide by.
     *
     * @return float Result of the division.
     */
    public function safeDivide(int|float $dividend, int|float $divisor): float
    {
        if ($divisor == 0.0) {
            throw new RuntimeException(
                'Division by zero is not allowed.'
            );
        }

        return (float) ($dividend / $divisor);
    }
}