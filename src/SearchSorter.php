<?php

declare(strict_types=1);

namespace App;

use BadMethodCallException;

class SearchSorter
{
    /**
     * Search linearly through an array and return the index of the first matching value.
     *
     * The implementation should inspect elements one by one from left to right. If the
     * target value is found, return its zero-based index. If the target does not exist in
     * the array, return -1.
     *
     * @param array<int, int|string> $items Indexed array to search.
     * @param int|string $target Value being searched for.
     *
     * @return int Zero-based index of the target, or -1 if not found.
     */
    public function linearSearch(array $items, int|string $target): int
    {
        foreach ($items as $index => $value) {
            if ($value == $target) {
                return $index;
            }
        }

        return -1;
    }

    /**
     * Search a pre-sorted array using the binary search algorithm.
     *
     * The implementation should repeatedly inspect the middle element and reduce the
     * search range until the target is found or the range becomes empty. The input array
     * is expected to be sorted in ascending order before this method is called.
     *
     * @param array<int, int|string> $items Ascending sorted indexed array.
     * @param int|string $target Value being searched for.
     *
     * @return int Zero-based index of the target, or -1 if not found.
     */
    public function binarySearch(array $items, int|string $target): int
    {
        $low = 0;
        $high = count($items) - 1;

        while ($low <= $high) {
            $mid = intdiv($low + $high, 2);
            $value = $items[$mid];

            if ($value == $target) {
                return $mid;
            }

            if ($value < $target) {
                $low = $mid + 1;
                continue;
            }

            $high = $mid - 1;
        }

        return -1;
    }

    /**
     * Sort an array in ascending order using bubble sort and count loop iterations.
     *
     * The implementation should return both the sorted array and the total number of
     * comparison iterations performed. The expected return shape for this project is:
     * `['sorted' => [...], 'iterations' => 0]`.
     *
     * @param array<int, int|float|string> $items Array to sort.
     *
     * @return array{sorted: array<int, int|float|string>, iterations: int}
     */
    public function bubbleSort(array $items): array
    {
        $iterations = 0;
        $count = count($items);

        for ($i = 0; $i < $count; $i++) {
            $swapped = false;

            for ($j = 0; $j < $count - 1 - $i; $j++) {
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

        return ['sorted' => $items, 'iterations' => $iterations];
    }

    /**
     * Sort an array in ascending order using selection sort and count loop iterations.
     *
     * The implementation should repeatedly find the smallest remaining element and move
     * it into its correct position. Return the result using the same structure required
     * for all sorting methods in this project.
     *
     * @param array<int, int|float|string> $items Array to sort.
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

        return ['sorted' => $items, 'iterations' => $iterations];
    }

    /**
     * Sort an array in ascending order using insertion sort and count loop iterations.
     *
     * The implementation should build a sorted portion of the array by taking one value
     * at a time and inserting it into the correct place. Return both the sorted array and
     * the total number of element comparisons made.
     *
     * @param array<int, int|float|string> $items Array to sort.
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
                if ($items[$j] > $key) {
                    $items[$j + 1] = $items[$j];
                    $j--;
                    continue;
                }

                break;
            }

            $items[$j + 1] = $key;
        }

        return ['sorted' => $items, 'iterations' => $iterations];
    }
}
