<?php

declare(strict_types=1);

namespace App;

use BadMethodCallException;

class FileHandler
{
    /**
     * Write a complete CSV file using the supplied associative record as the first row.
     *
     * The implementation should create or overwrite the target file, write a header row
     * based on the keys of the provided associative array, and then write the record values
     * in the same order as the header. Students should validate that the record is not empty
     * and handle file-open or file-write failures safely.
     *
     * @param string $filePath Absolute or relative path to the CSV file to create.
     * @param array<string, scalar|null> $record Associative student record to write.
     *
     * @return bool True when the write succeeds, otherwise false or an exception depending on the chosen design.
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

        $headers = array_keys($record);
        $values = array_values($record);

        $success = fputcsv($handle, $headers) !== false && fputcsv($handle, $values) !== false;
        fclose($handle);

        return $success;
    }

    /**
     * Read every row from a CSV file and return an array of associative arrays.
     *
     * The implementation should open the file, read the first row as column headers,
     * then map every subsequent row into an associative array using those headers.
     * If the file does not exist, the method should handle the case gracefully in the
     * way defined by the project requirements and tests.
     *
     * @param string $filePath Absolute or relative path to the CSV file to read.
     *
     * @return array<int, array<string, string>> All records as associative arrays.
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

        $headers = fgetcsv($handle);
        if ($headers === false || $headers === null || count($headers) === 0) {
            fclose($handle);
            return [];
        }

        $records = [];
        while (($row = fgetcsv($handle)) !== false) {
            if ($row === null || $row === [null] || $row === []) {
                continue;
            }

            if (count($row) < count($headers)) {
                $row = array_pad($row, count($headers), '');
            }

            if (count($row) > count($headers)) {
                $row = array_slice($row, 0, count($headers));
            }

            $records[] = array_combine($headers, $row);
        }

        fclose($handle);
        return $records;
    }

    /**
     * Append one associative record to an existing CSV file, creating headers if needed.
     *
     * The implementation should append a new row without destroying existing data.
     * If the file is empty or missing, it should create the file and write the header
     * row before appending the data row. The header order must match the array key order.
     *
     * @param string $filePath Absolute or relative path to the CSV file to append to.
     * @param array<string, scalar|null> $record Associative student record to append.
     *
     * @return bool True when the append succeeds, otherwise false or an exception depending on the chosen design.
     */
    public function appendRecord(string $filePath, array $record): bool
    {
        if (empty($record)) {
            return false;
        }

        $headers = array_keys($record);
        $needsHeader = !file_exists($filePath) || filesize($filePath) === 0;

        if (!$needsHeader) {
            $source = @fopen($filePath, 'r');
            if ($source === false) {
                return false;
            }

            $existingHeaders = fgetcsv($source);
            fclose($source);

            if ($existingHeaders !== false && $existingHeaders !== null && count($existingHeaders) > 0) {
                $headers = $existingHeaders;
            } else {
                $needsHeader = true;
            }
        }

        $handle = @fopen($filePath, 'a');
        if ($handle === false) {
            return false;
        }

        if ($needsHeader && fputcsv($handle, $headers) === false) {
            fclose($handle);
            return false;
        }

        $values = [];
        foreach ($headers as $header) {
            $values[] = array_key_exists($header, $record) ? $record[$header] : '';
        }

        $success = fputcsv($handle, $values) !== false;
        fclose($handle);

        return $success;
    }
}
