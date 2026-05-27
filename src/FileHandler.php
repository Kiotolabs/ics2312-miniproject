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
        // TODO: Open the file in write mode ('w') so an existing file is replaced.
        // TODO: Write the CSV header using the record keys.
        // TODO: Write the record values in the same column order as the header.
        // TODO: Close the file handle before returning.
        // TODO: Implement graceful error handling for invalid paths or write failures.
        // 1. Validate that the dataset is not empty
        if (empty($record)) {
            return false;
        }

        try {
            $file = @fopen($filePath, "w");

            if ($file === false) {
                throw new \Exception("Failed to open file path: " . $filePath);
            }

            $headers = array_keys($record);
            fputcsv($file, $headers);
            fputcsv($file, $record);

            fclose($file);

            return true;
        } catch (\Exception $e) {
            return false;
        }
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
        // TODO: Check whether the target file exists before attempting to open it.
        // TODO: Read the first row as CSV headers with fgetcsv().
        // TODO: Read the remaining rows and combine each row with the headers.
        // TODO: Return an empty array when the file is missing or contains no data.
        // TODO: Close the file handle in all normal execution paths.
        if (!file_exists($filePath) || !is_readable($filePath)) {
            return [];
        }

        $file = @fopen($filePath, "r");
        if ($file === false) {
            return [];
        }

        $headers = fgetcsv($file);
        if ($headers === false || $headers === null) {
            fclose($file);
            return [];
        }

        $records = [];
        while (($row = fgetcsv($file)) !== false) {
            if ($row !== [null]) { // Skip empty lines safely
                // Handle cases where the row length might not match headers length
                if (count($headers) === count($row)) {
                    $records[] = array_combine($headers, $row);
                }
            }
        }

        fclose($file);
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
        // TODO: Detect whether the file exists and whether it is empty.
        // TODO: Open the file in append mode ('a') so new records are added at the end.
        // TODO: Write headers first if the file is new or empty.
        // TODO: Append the record values in the same order as the header.
        // TODO: Close the handle and report success or failure clearly.
        if (empty($record)) {
            return false;
        }

        $fileExists = file_exists($filePath);
        $fileEmpty = $fileExists ? (filesize($filePath) === 0) : true;

        try {
            $file = @fopen($filePath, "a");
            if ($file === false) {
                throw new \Exception("Failed to open file path for appending: " . $filePath);
            }

            if ($fileEmpty) {
                $headers = array_keys($record);
                fputcsv($file, $headers);
            }

            fputcsv($file, $record);
            fclose($file);

            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}
