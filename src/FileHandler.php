<?php

declare(strict_types=1);

namespace App;

/**
 * ICS 2371 — Mini-Project: Phase 1 — File Handling
 *
 * @author     Backyard Scientist
 * @student    ENE212-0071/2023
 * @phase      Phase 1 of 4
 * @unit       ICS 2312
 */

class FileHandler
{
    /**
     * Create or overwrite a CSV file with a header row and exactly one data row.
     *
     * The header is derived from the keys of $record.
     * The file is opened in 'w' mode, so any existing content is replaced.
     *
     * @param string $filePath Absolute or relative path to the CSV file.
     * @param array  $record   Associative array representing one student record.
     *                         Keys become the header row; values become the data row.
     * @return bool            true on success, false on failure.
     */
    public function writeRecord(string $filePath, array $record): bool
    {
        $handle = fopen($filePath, 'w');
        if ($handle === false) {
            return false;
        }

        // Write header row (keys)
        if (fputcsv($handle, array_keys($record), ',') === false) {
            fclose($handle);
            return false;
        }

        // Write the single data row (values)
        if (fputcsv($handle, array_values($record), ',') === false) {
            fclose($handle);
            return false;
        }

        fclose($handle);
        return true;
    }

    /**
     * Read all rows from a CSV file and return them as associative arrays.
     *
     * The first row is treated as the header definition.
     * Each subsequent row is combined with the header to produce an associative array.
     * Returns an empty array if the file does not exist, is empty, or has only headers.
     *
     * @param string $filePath Path to the CSV file.
     * @return array           Numerically indexed array of associative arrays.
     */
    public function readAllRecords(string $filePath): array
    {
        if (!file_exists($filePath)) {
            return [];
        }

        $handle = fopen($filePath, 'r');
        if ($handle === false) {
            return [];
        }

        // Read the header row
        $headers = fgetcsv($handle, 0, ',');
        if ($headers === false || $headers === null) {
            fclose($handle);
            return [];
        }

        $records = [];
        while (($row = fgetcsv($handle, 0, ',')) !== false) {
            // Skip blank lines (fgetcsv returns [null] for empty lines)
            if ($row === [null]) {
                continue;
            }
            // Combine header keys with row values
            $records[] = array_combine($headers, $row);
        }

        fclose($handle);
        return $records;
    }

    /**
     * Append a single record to an existing CSV file.
     *
     * If the file does not exist or is empty, write the header row first,
     * then the data row. If the file already exists and has content, append
     * only the data row (headers already present).
     *
     * @param string $filePath Path to the CSV file.
     * @param array  $record   Associative array representing one student record.
     * @return bool            true on success, false on failure.
     */
    public function appendRecord(string $filePath, array $record): bool
    {
        $isNewFile = !file_exists($filePath) || filesize($filePath) === 0;

        $handle = fopen($filePath, 'a');
        if ($handle === false) {
            return false;
        }

        // Write header only when creating a new/empty file
        if ($isNewFile) {
            if (fputcsv($handle, array_keys($record), ',') === false) {
                fclose($handle);
                return false;
            }
        }

        // Write the data row
        if (fputcsv($handle, array_values($record), ',') === false) {
            fclose($handle);
            return false;
        }

        fclose($handle);
        return true;
    }
}