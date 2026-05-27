<?php

declare(strict_types=1);

namespace App;

class SearchSorter
{
    /**
     * Search linearly through an array and return the index of the first matching value.
     */
    public function linearSearch(array $items, int|string $target): int
    {
        for ($i = 0; $i < count($items); $i++) {
            if ($items[$i] === $target) {
                return $i;
            }
        }
        return -1;
    }

    /**
     * Search a pre-sorted array using the binary search algorithm.
     */
    public function binarySearch(array $items, int|string $target): int
    {
        $low = 0;
        $high = count($items) - 1;

        while ($low <= $high) {
            $mid = intdiv($low + $high, 2);

            if ($items[$mid] === $target) {
                return $mid;
            } elseif ($items[$mid] < $target) {
                $low = $mid + 1;
            } else {
                $high = $mid - 1;
            }
        }

        return -1;
    }

    /**
     * Sort an array in ascending order using bubble sort and count loop iterations.
     */
    public function bubbleSort(array $items): array
    {
        $n = count($items);
        $iterations = 0;

        for ($i = 0; $i < $n - 1; $i++) {
            for ($j = 0; $j < $n - $i - 1; $j++) {
                $iterations++;
                if ($items[$j] > $items[$j + 1]) {
                    [$items[$j], $items[$j + 1]] = [$items[$j + 1], $items[$j]];
                }
            }
        }

        return ['sorted' => $items, 'iterations' => $iterations];
    }

    /**
     * Sort an array in ascending order using selection sort and count loop iterations.
     */
    public function selectionSort(array $items): array
    {
        $n = count($items);
        $iterations = 0;

        for ($i = 0; $i < $n - 1; $i++) {
            $minIndex = $i;
            for ($j = $i + 1; $j < $n; $j++) {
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
     */
    public function insertionSort(array $items): array
    {
        $n = count($items);
        $iterations = 0;

        for ($i = 1; $i < $n; $i++) {
            $key = $items[$i];
            $j = $i - 1;

            while ($j >= 0 && $items[$j] > $key) {
                $iterations++;
                $items[$j + 1] = $items[$j];
                $j--;
            }
            // Count the final comparison that broke the loop (when $items[$j] <= $key)
            if ($j >= 0) {
                $iterations++;
            }
            $items[$j + 1] = $key;
        }

        return ['sorted' => $items, 'iterations' => $iterations];
    }
}
