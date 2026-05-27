<?php

declare(strict_types=1);

namespace App;

class FileHandler
{
    /**
     * Write a complete CSV file using the supplied associative record as the first row.
     */
    public function writeRecord(string $filePath, array $record): bool
    {
        if (empty($record)) {
            return false;
        }

        $handle = @fopen($filePath, 'w');
        if ($handle === false) {
            return false;
        }

        // Write header row (keys)
        if (fputcsv($handle, array_keys($record)) === false) {
            fclose($handle);
            return false;
        }

        // Write data row (values)
        if (fputcsv($handle, array_values($record)) === false) {
            fclose($handle);
            return false;
        }

        fclose($handle);
        return true;
    }

    /**
     * Read every row from a CSV file and return an array of associative arrays.
     */
    public function readAllRecords(string $filePath): array
    {
        if (!file_exists($filePath)) {
            return [];
        }

        $handle = @fopen($filePath, 'r');
        if ($handle === false) {
            return [];
        }

        // Read header row
        $headers = fgetcsv($handle);
        if ($headers === false || $headers === null) {
            fclose($handle);
            return [];
        }

        $records = [];
        while (($row = fgetcsv($handle)) !== false) {
            if ($row !== null) {
                $records[] = array_combine($headers, $row);
            }
        }

        fclose($handle);
        return $records;
    }

    /**
     * Append one associative record to an existing CSV file, creating headers if needed.
     */
    public function appendRecord(string $filePath, array $record): bool
    {
        if (empty($record)) {
            return false;
        }

        $needsHeader = !file_exists($filePath) || filesize($filePath) === 0;

        $handle = @fopen($filePath, 'a');
        if ($handle === false) {
            return false;
        }

        // Write header if file is new or empty
        if ($needsHeader) {
            if (fputcsv($handle, array_keys($record)) === false) {
                fclose($handle);
                return false;
            }
        }

        // Append the data row
        if (fputcsv($handle, array_values($record)) === false) {
            fclose($handle);
            return false;
        }

        fclose($handle);
        return true;
    }
}
