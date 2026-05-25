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
        // Validate that the record is not empty
        if (empty($record)) {
            return false;
        }

        // Open the file in write mode ('w') so an existing file is replaced.
        // The '@' suppresses default PHP warning messages so we can handle errors gracefully.
        $fileHandle = @fopen($filePath, 'w');
        if ($fileHandle === false) {
            return false;
        }

        // Write the CSV header using the record keys.
        $headers = array_keys($record);
        if (fputcsv($fileHandle, $headers) === false) {
            fclose($fileHandle);
            return false;
        }

        // Write the record values in the same column order as the header.
        if (fputcsv($fileHandle, $record) === false) {
            fclose($fileHandle);
            return false;
        }

        // Close the file handle before returning.
        fclose($fileHandle);
        return true;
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
        // Check whether the target file exists before attempting to open it.
        if (!file_exists($filePath) || !is_readable($filePath)) {
            return [];
        }

        $fileHandle = @fopen($filePath, 'r');
        if ($fileHandle === false) {
            return [];
        }

        // Read the first row as CSV headers with fgetcsv().
        $headers = fgetcsv($fileHandle);

        // Return an empty array if headers are empty or file contains no data.
        if ($headers === false || $headers === null) {
            fclose($fileHandle);
            return [];
        }

        $records = [];

        // Read the remaining rows and combine each row with the headers.
        while (($row = fgetcsv($fileHandle)) !== false) {
            // Skips completely blank rows
            if ($row === [null] || empty($row)) {
                continue;
            }

            // array_combine creates the associative map ['header' => 'value']
            if (count($headers) === count($row)) {
                $records[] = array_combine($headers, $row);
            }
        }

        // Close the file handle in all normal execution paths.
        fclose($fileHandle);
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

        // Detect whether the file exists and whether it is empty.
        $isNewOrEmpty = !file_exists($filePath) || filesize($filePath) === 0;

        // Open the file in append mode ('a') so new records are added at the end.
        $fileHandle = @fopen($filePath, 'a');
        if ($fileHandle === false) {
            return false;
        }

        // Write headers first if the file is new or empty.
        if ($isNewOrEmpty) {
            $headers = array_keys($record);
            if (fputcsv($fileHandle, $headers) === false) {
                fclose($fileHandle);
                return false;
            }
        }

        // Append the record values in the same order as the header.
        if (fputcsv($fileHandle, $record) === false) {
            fclose($fileHandle);
            return false;
        }

        // Close the handle and report success or failure clearly.
        fclose($fileHandle);
        return true;
    }
}
