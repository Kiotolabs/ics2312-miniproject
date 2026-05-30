<?php

declare(strict_types=1);

namespace App;

/**
 * ICS 2371 — Mini-Project: Phase 4 — Error Handling & Debugging
 *
 * @author     Backyard Scientist
 * @student    ENE212-0071/2023
 * @phase      Phase 4 of 4
 * @unit       ICS 2312
 */

class ErrorHandler
{
    /**
     * Safely read the entire contents of a file as a string.
     *
     * Throws a RuntimeException with a descriptive message if:
     * - The file does not exist.
     * - The file exists but cannot be read (permission denied or other I/O error).
     *
     * @param string $filePath Path to the file to read.
     * @return string          Full file contents as a string.
     * @throws \RuntimeException If the file is missing or unreadable.
     */
    public function safeReadFile(string $filePath): string
    {
        if (!file_exists($filePath)) {
            throw new \RuntimeException(
                "File not found: '{$filePath}'. Please check the path and try again."
            );
        }

        if (!is_readable($filePath)) {
            throw new \RuntimeException(
                "File is not readable: '{$filePath}'. Check file permissions."
            );
        }

        $contents = file_get_contents($filePath);

        if ($contents === false) {
            throw new \RuntimeException(
                "Failed to read file: '{$filePath}'. An unexpected I/O error occurred."
            );
        }

        return $contents;
    }

    /**
     * Safely write a string to a file.
     *
     * Creates or overwrites the file. Throws a RuntimeException with a
     * descriptive message if the write operation fails (e.g., the directory
     * does not exist or lacks write permissions).
     *
     * @param string $filePath Path to the file to write.
     * @param string $content  Content to write.
     * @return int             Number of bytes written.
     * @throws \RuntimeException If the file cannot be written.
     */
    public function safeWriteFile(string $filePath, string $content): int
    {
        // Check that the parent directory exists and is writable
        $dir = dirname($filePath);

        if (!is_dir($dir)) {
            throw new \RuntimeException(
                "Cannot write file: directory '{$dir}' does not exist."
            );
        }

        if (!is_writable($dir)) {
            throw new \RuntimeException(
                "Cannot write file: directory '{$dir}' is not writable. Check permissions."
            );
        }

        $bytesWritten = file_put_contents($filePath, $content);

        if ($bytesWritten === false) {
            throw new \RuntimeException(
                "Failed to write to file: '{$filePath}'. An unexpected I/O error occurred."
            );
        }

        return $bytesWritten;
    }

    /**
     * Safely divide two numbers, guarding against division by zero.
     *
     * Throws a RuntimeException with a descriptive message if the divisor is zero.
     * This prevents a fatal PHP error and allows the caller to handle the
     * failure gracefully via try-catch.
     *
     * @param int|float $dividend The number to be divided.
     * @param int|float $divisor  The number to divide by.
     * @return float              The result of $dividend / $divisor.
     * @throws \RuntimeException  If $divisor is zero.
     */
    public function safeDivide(int|float $dividend, int|float $divisor): float
    {
        if ($divisor == 0) {
            throw new \RuntimeException(
                "Division by zero is not allowed. Divisor must be a non-zero value."
            );
        }

        return (float)($dividend / $divisor);
    }
}