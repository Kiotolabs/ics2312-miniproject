<?php

declare(strict_types=1);

/**
 * Author: Declan Munene
 * Reg No: ENE212-0061/2023
 */

namespace App;

class SearchSorter
{
    /**
     * Search linearly through an array and return the index of the first matching value.
     *
     * @param array<int, int|string> $items
     * @param int|string $target
     *
     * @return int
     */
    public function linearSearch(array $items, int|string $target): int
    {
        foreach ($items as $index => $value) {
            if ($value === $target) {
                return $index;
            }
        }

        return -1;
    }

    /**
     * Search a pre-sorted array using the binary search algorithm.
     *
     * @param array<int, int|string> $items
     * @param int|string $target
     *
     * @return int
     */
    public function binarySearch(array $items, int|string $target): int
    {
        $low = 0;
        $high = count($items) - 1;

        while ($low <= $high) {
            $mid = intdiv($low + $high, 2);

            if ($items[$mid] === $target) {
                return $mid;
            }

            if ($items[$mid] < $target) {
                $low = $mid + 1;
            } else {
                $high = $mid - 1;
            }
        }

        return -1;
    }

    /**
     * Sort an array in ascending order using bubble sort.
     *
     * @param array<int, int|float|string> $items
     *
     * @return array{sorted: array<int, int|float|string>, iterations: int}
     */
    public function bubbleSort(array $items): array
    {
        $iterations = 0;
        $count = count($items);

        for ($i = 0; $i < $count - 1; $i++) {
            $swapped = false;

            for ($j = 0; $j < $count - $i - 1; $j++) {
                $iterations++;

                if ($items[$j] > $items[$j + 1]) {
                    [$items[$j], $items[$j + 1]] = [$items[$j + 1], $items[$j]];
                    $swapped = true;
                }
            }

            if (!$swapped) {
                break;
            }
        }

        return [
            'sorted' => $items,
            'iterations' => $iterations,
        ];
    }

    /**
     * Sort an array in ascending order using selection sort.
     *
     * @param array<int, int|float|string> $items
     *
     * @return array{sorted: array<int, int|float|string>, iterations: int}
     */
    public function selectionSort(array $items): array
    {
        $iterations = 0;
        $count = count($items);

        for ($i = 0; $i < $count - 1; $i++) {
            $minIndex = $i;

            for ($j = $i + 1; $j < $count; $j++) {
                $iterations++;

                if ($items[$j] < $items[$minIndex]) {
                    $minIndex = $j;
                }
            }

            if ($minIndex !== $i) {
                [$items[$i], $items[$minIndex]] = [$items[$minIndex], $items[$i]];
            }
        }

        return [
            'sorted' => $items,
            'iterations' => $iterations,
        ];
    }

    /**
     * Sort an array in ascending order using insertion sort.
     *
     * @param array<int, int|float|string> $items
     *
     * @return array{sorted: array<int, int|float|string>, iterations: int}
     */
    public function insertionSort(array $items): array
    {
        $iterations = 0;
        $count = count($items);

        for ($i = 1; $i < $count; $i++) {
            $key = $items[$i];
            $j = $i - 1;

            while ($j >= 0) {
                $iterations++;

                if ($items[$j] <= $key) {
                    break;
                }

                $items[$j + 1] = $items[$j];
                $j--;
            }

            $items[$j + 1] = $key;
        }

        return [
            'sorted' => $items,
            'iterations' => $iterations,
        ];
    }
}