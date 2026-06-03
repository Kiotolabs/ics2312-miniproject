<?php

declare(strict_types=1);

namespace App;

use InvalidArgumentException;
use RuntimeException;

class FileHandler
{
    public function makeRecord(string $name, string $regNo, string $age, string $email): array
    {
        return [
            'name'   => $name,
            'reg_no' => $regNo,
            'age'    => $age,
            'email'  => $email,
        ];
    }

    public function writeRecord(string $filePath, array $record): bool
    {
        if (empty($record)) {
            throw new InvalidArgumentException('Record cannot be empty');
        }

        $handle = fopen($filePath, 'w');

        if ($handle === false) {
            throw new RuntimeException("Failed to open file for writing: {$filePath}");
        }

        try {
            $headerResult = fputcsv($handle, array_keys($record));
            $valuesResult = fputcsv($handle, array_values($record));

            if ($headerResult === false || $valuesResult === false) {
                throw new RuntimeException("Failed to write CSV data to: {$filePath}");
            }
        } finally {
            fclose($handle);
        }

        return true;
    }

    public function readAllRecords(string $filePath): array
    {
        if (!file_exists($filePath)) {
            return [];
        }

        $handle = fopen($filePath, 'r');

        if ($handle === false) {
            throw new RuntimeException("Failed to open file for reading: {$filePath}");
        }

        $records = [];

        try {
            $headers = fgetcsv($handle);

            if ($headers === false || $headers === null) {
                return [];
            }

            while (($row = fgetcsv($handle)) !== false) {
                $records[] = array_combine($headers, $row);
            }
        } finally {
            fclose($handle);
        }

        return $records;
    }

    public function appendRecord(string $filePath, array $record): bool
    {
        if (empty($record)) {
            throw new InvalidArgumentException('Record cannot be empty');
        }

        $needsHeader = !file_exists($filePath) || filesize($filePath) === 0;

        $handle = fopen($filePath, 'a');

        if ($handle === false) {
            throw new RuntimeException("Failed to open file for appending: {$filePath}");
        }

        try {
            if ($needsHeader) {
                $headerResult = fputcsv($handle, array_keys($record));

                if ($headerResult === false) {
                    throw new RuntimeException("Failed to write CSV headers to: {$filePath}");
                }
            }

            $valuesResult = fputcsv($handle, array_values($record));

            if ($valuesResult === false) {
                throw new RuntimeException("Failed to append CSV record to: {$filePath}");
            }
        } finally {
            fclose($handle);
        }

        return true;
    }
}