<?php

declare(strict_types=1);

/**
 * Author: Declan Munene
 * Reg No: ENE212-0061/2023
 */

namespace App;

use InvalidArgumentException;
use RuntimeException;

class FileHandler
{
    /**
     * Write a complete CSV file using the supplied associative record as the first row.
     *
     * @param string $filePath
     * @param array<string, scalar|null> $record
     *
     * @return bool
     */
    public function writeRecord(string $filePath, array $record): bool
    {
        if (empty($record)) {
            throw new InvalidArgumentException('Record cannot be empty.');
        }

        $handle = fopen($filePath, 'w');

        if ($handle === false) {
            throw new RuntimeException(
                sprintf('Unable to open file for writing: %s', $filePath)
            );
        }

        if (fputcsv($handle, array_keys($record)) === false) {
            fclose($handle);
            throw new RuntimeException('Failed to write CSV header.');
        }

        if (fputcsv($handle, array_values($record)) === false) {
            fclose($handle);
            throw new RuntimeException('Failed to write CSV record.');
        }

        fclose($handle);

        return true;
    }

    /**
     * Read every row from a CSV file and return an array of associative arrays.
     *
     * @param string $filePath
     *
     * @return array<int, array<string, string>>
     */
    public function readAllRecords(string $filePath): array
    {
        if (!file_exists($filePath) || filesize($filePath) === 0) {
            return [];
        }

        $handle = fopen($filePath, 'r');

        if ($handle === false) {
            return [];
        }

        $headers = fgetcsv($handle);

        if ($headers === false) {
            fclose($handle);
            return [];
        }

        $records = [];

        while (($row = fgetcsv($handle)) !== false) {
            $records[] = array_combine($headers, $row);
        }

        fclose($handle);

        return $records;
    }

    /**
     * Append one associative record to an existing CSV file, creating headers if needed.
     *
     * @param string $filePath
     * @param array<string, scalar|null> $record
     *
     * @return bool
     */
    public function appendRecord(string $filePath, array $record): bool
    {
        if (empty($record)) {
            throw new InvalidArgumentException('Record cannot be empty.');
        }

        $isNewFile = !file_exists($filePath) || filesize($filePath) === 0;

        $handle = fopen($filePath, 'a');

        if ($handle === false) {
            throw new RuntimeException(
                sprintf('Unable to open file for appending: %s', $filePath)
            );
        }

        if ($isNewFile) {
            if (fputcsv($handle, array_keys($record)) === false) {
                fclose($handle);
                throw new RuntimeException('Failed to write CSV header.');
            }
        }

        if (fputcsv($handle, array_values($record)) === false) {
            fclose($handle);
            throw new RuntimeException('Failed to append CSV record.');
        }

        fclose($handle);

        return true;
    }
}