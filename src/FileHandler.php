<?php

class FileHandler
{
    /**
     * Create or overwrite a CSV file with a header row and one data row
     * 
     * @param string $filePath Path to the CSV file
     * @param array $record Associative array representing one record
     * @return bool True on success, false on failure
     */
    public function writeRecord(string $filePath, array $record): bool
    {
        $header = ['name', 'reg_no', 'age', 'email', 'mark1', 'mark2', 'mark3', 'mark4'];

        // Ensure record has all required keys
        $orderedRecord = [];
        foreach ($header as $key) {
            $orderedRecord[] = $record[$key] ?? '';
        }

        $handle = fopen($filePath, 'w');
        if ($handle === false) {
            return false;
        }

        // Write header
        if (fputcsv($handle, $header) === false) {
            fclose($handle);
            return false;
        }

        // Write data row
        $result = fputcsv($handle, $orderedRecord);
        fclose($handle);

        return $result !== false;
    }

    /**
     * Read all records from a CSV file as associative arrays
     * 
     * @param string $filePath Path to the CSV file
     * @return array Array of associative arrays, empty array if file doesn't exist or is empty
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

        $records = [];

        // Read header row
        $header = fgetcsv($handle);
        if ($header === false) {
            fclose($handle);
            return [];
        }

        // Read data rows
        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) === count($header)) {
                $record = [];
                foreach ($header as $index => $key) {
                    $record[$key] = $row[$index];
                }
                $records[] = $record;
            }
        }

        fclose($handle);
        return $records;
    }

    /**
     * Append a record to an existing CSV file
     * 
     * @param string $filePath Path to the CSV file
     * @param array $record Associative array representing one record
     * @return bool True on success, false on failure
     */
    public function appendRecord(string $filePath, array $record): bool
    {
        $header = ['name', 'reg_no', 'age', 'email', 'mark1', 'mark2', 'mark3', 'mark4'];

        // Check if file is new or empty
        $fileIsNew = !file_exists($filePath) || filesize($filePath) === 0;

        // Ordered record
        $orderedRecord = [];
        foreach ($header as $key) {
            $orderedRecord[] = $record[$key] ?? '';
        }

        $mode = $fileIsNew ? 'w' : 'a';
        $handle = fopen($filePath, $mode);
        if ($handle === false) {
            return false;
        }

        // Write header if file is new
        if ($fileIsNew) {
            if (fputcsv($handle, $header) === false) {
                fclose($handle);
                return false;
            }
        }

        // Write data row
        $result = fputcsv($handle, $orderedRecord);
        fclose($handle);

        return $result !== false;
    }
}
