<?php

class ErrorHandler
{
    /**
     * Safely read a file's contents with proper error handling
     * 
     * @param string $filePath Path to the file to read
     * @return string File contents
     * @throws RuntimeException If file doesn't exist, isn't readable, or read fails
     */
    public function safeReadFile(string $filePath): string
    {
        // Check if file exists
        if (!file_exists($filePath)) {
            throw new RuntimeException("File not found: {$filePath}");
        }

        // Check if file is readable
        if (!is_readable($filePath)) {
            throw new RuntimeException("File is not readable: {$filePath}");
        }

        // Attempt to read file
        $contents = file_get_contents($filePath);

        if ($contents === false) {
            throw new RuntimeException("Failed to read file contents: {$filePath}");
        }

        return $contents;
    }

    /**
     * Safely write content to a file with proper error handling
     * 
     * @param string $filePath Path to the file to write
     * @param string $content Content to write to the file
     * @return int Number of bytes written
     * @throws RuntimeException If directory can't be created, file isn't writable, or write fails
     */
    public function safeWriteFile(string $filePath, string $content): int
    {
        $directory = dirname($filePath);

        // Create directory if it doesn't exist
        if (!is_dir($directory)) {
            if (!mkdir($directory, 0777, true)) {
                throw new RuntimeException("Failed to create directory: {$directory}");
            }
        }

        // Check if directory is writable (if it exists)
        if (file_exists($directory) && !is_writable($directory)) {
            throw new RuntimeException("Directory is not writable: {$directory}");
        }

        // Attempt to write file
        $bytesWritten = file_put_contents($filePath, $content);

        if ($bytesWritten === false) {
            throw new RuntimeException("Failed to write content to file: {$filePath}");
        }

        return $bytesWritten;
    }

    /**
     * Safely divide two numbers with division-by-zero protection
     * 
     * @param int|float $dividend The number to be divided
     * @param int|float $divisor The number to divide by
     * @return float Result of division
     * @throws RuntimeException If divisor is zero
     */
    public function safeDivide(int|float $dividend, int|float $divisor): float
    {
        if ($divisor == 0) {
            throw new RuntimeException("Division by zero is not allowed");
        }

        return (float)($dividend / $divisor);
    }
}
