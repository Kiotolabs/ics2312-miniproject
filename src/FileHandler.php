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

        // Open the file in write mode, suppressing warnings if it fails
        $handle = @fopen($filePath, 'w');
        if ($handle === false) {
            return false;
        }

        // Write the headers (keys) and the first row (values)
        fputcsv($handle, array_keys($record));
        fputcsv($handle, array_values($record));
        
        fclose($handle);

        return true;
    }

    /**
     * Read every row from a CSV file and return an array of associative arrays.
     */
    public function readAllRecords(string $filePath): array
    {
        // Gracefully handle missing or empty files
        if (!file_exists($filePath) || !is_readable($filePath) || filesize($filePath) === 0) {
            return [];
        }

        $handle = @fopen($filePath, 'r');
        if ($handle === false) {
            return [];
        }

        // The first row contains our associative array keys
        $headers = fgetcsv($handle);
        if ($headers === false || $headers === null) {
            fclose($handle);
            return [];
        }

        $records = [];
        
        // Loop through the remaining rows and map them to the headers
        while (($row = fgetcsv($handle)) !== false) {
            // Ensure the row has the same number of columns as the header before combining
            if (count($headers) === count($row)) {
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

        // Check if we need to create the header row
        $writeHeaders = !file_exists($filePath) || filesize($filePath) === 0;
        
        $handle = @fopen($filePath, 'a');
        if ($handle === false) {
            return false;
        }

        if ($writeHeaders) {
            fputcsv($handle, array_keys($record));
        }

        fputcsv($handle, array_values($record));
        
        fclose($handle);

        return true;
    }
}