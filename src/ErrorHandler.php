<?php

declare(strict_types=1);

namespace App;

use RuntimeException;

class ErrorHandler
{
    /**
     * Read and return the contents of a file while handling missing or unreadable files safely.
     *
     * The implementation should check whether the file exists and is readable, then return
     * its contents as a string. If the file is missing or cannot be read, the method should
     * throw an appropriate exception with a clear message.
     *
     * @param string $filePath Absolute or relative path to the file to read.
     *
     * @return string File contents.
     */
    public function safeReadFile(string $filePath): string
    {
        // 1. TODO: Verify that the file exists before attempting to read it.
        if (!file_exists($filePath)) {
            // 4. TODO: Throw a clear exception when the file is missing or unreadable.
            throw new RuntimeException("File does not exist: {$filePath}");
        }

        // 2. TODO: Verify that the file is readable.
        if (!is_readable($filePath)) {
            throw new RuntimeException("File is not readable: {$filePath}");
        }

        // 3. TODO: Read and return the file contents as a string.
        $contents = @file_get_contents($filePath);
        if ($contents === false) {
            throw new RuntimeException("Failed to read file contents: {$filePath}");
        }

        return $contents;
    }

    /**
     * Write text content to a file while reporting unwritable destinations safely.
     *
     * The implementation should create or overwrite the target file and return the number
     * of bytes written. If the destination path cannot be written, the method should throw
     * an appropriate exception with a clear message.
     *
     * @param string $filePath Absolute or relative path to the file to write.
     * @param string $content Content to be written to the file.
     *
     * @return int Number of bytes written.
     */
    public function safeWriteFile(string $filePath, string $content): int
    {
        // 1 & 3. TODO: Attempt to write the full string content and detect unwritable paths.
        // @ suppresses any raw PHP warnings so our clean RuntimeException handles it instead.
        $bytesWritten = @file_put_contents($filePath, $content);

        // 4. TODO: Throw a clear exception when the write cannot be completed.
        if ($bytesWritten === false) {
            throw new RuntimeException("Destination path is unwritable or write failed: {$filePath}");
        }

        // 2. TODO: Return the exact number of bytes written when successful.
        return $bytesWritten;
    }

    /**
     * Divide two numbers safely and reject division by zero.
     *
     * The implementation should return the division result as a float. If the divisor is
     * zero, the method should throw an appropriate exception rather than allowing unsafe
     * behavior to continue.
     *
     * @param int|float $dividend Number being divided.
     * @param int|float $divisor Number to divide by.
     *
     * @return float Result of the division.
     */
    public function safeDivide(int|float $dividend, int|float $divisor): float
    {
        // 1. TODO: Check whether the divisor is zero before performing division.
        // We check against both integer 0 and float 0.0 using a loose comparison or direct check
        if ($divisor == 0) {
            // 2. TODO: Throw a clear exception when division by zero is attempted.
            throw new RuntimeException("Division by zero is encountered.");
        }

        // 3. TODO: Perform the division and return the result as a float.
        return (float) ($dividend / $divisor);
    }
}
