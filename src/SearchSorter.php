<?php

declare(strict_types=1);

namespace App;

/**
 * ICS 2371 - Mini-Project: Phase 2 - Search & Sort Algorithms
 *
 * @author     Backyard Scientist
 * @student    ENE212-0071/2023
 * @phase      Phase 2 of 4
 * @unit       ICS 2312
 */

class SearchSorter
{
    /**
     * Linear search: scan elements from index 0 until the target is found.
     *
     * Time complexity: O(n) worst/average, O(1) best.
     * Works on both sorted and unsorted arrays.
     *
     * @param array          $items  Numerically indexed array of values.
     * @param int|string     $target Value to search for.
     * @return int           Index of $target if found, or -1 if not found.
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
     * Binary search: repeatedly halve the search space on a sorted array.
     *
     * Time complexity: O(log n) worst/average, O(1) best.
     * Requires the input array to be sorted in ascending order.
     *
     * @param array          $items  Sorted (ascending) numerically indexed array.
     * @param int|string     $target Value to search for.
     * @return int           Index of $target if found, or -1 if not found.
     */
    public function binarySearch(array $items, int|string $target): int
    {
        $low  = 0;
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
     * Bubble sort: repeatedly compare and swap adjacent elements.
     *
     * Each full pass moves the largest unsorted element to its correct position.
     * Uses the optimised early-exit flag: if no swaps occur in a pass, the array
     * is already sorted and the algorithm terminates.
     *
     * Iteration count: counts every comparison of adjacent elements.
     *
     * @param array $items Unsorted numerically indexed array.
     * @return array       ['sorted' => [...], 'iterations' => int]
     */
    public function bubbleSort(array $items): array
    {
        $n          = count($items);
        $iterations = 0;

        for ($i = 0; $i < $n - 1; $i++) {
            $swapped = false;

            for ($j = 0; $j < $n - 1 - $i; $j++) {
                $iterations++;
                if ($items[$j] > $items[$j + 1]) {
                    // Swap
                    [$items[$j], $items[$j + 1]] = [$items[$j + 1], $items[$j]];
                    $swapped = true;
                }
            }

            // Early exit: array is already sorted
            if (!$swapped) {
                break;
            }
        }

        return ['sorted' => $items, 'iterations' => $iterations];
    }

    /**
     * Selection sort: on each pass, find the minimum element in the unsorted
     * portion and swap it into its correct position.
     *
     * Iteration count: counts every comparison made when scanning for the minimum.
     *
     * @param array $items Unsorted numerically indexed array.
     * @return array       ['sorted' => [...], 'iterations' => int]
     */
    public function selectionSort(array $items): array
    {
        $n          = count($items);
        $iterations = 0;

        for ($i = 0; $i < $n - 1; $i++) {
            $minIndex = $i;

            for ($j = $i + 1; $j < $n; $j++) {
                $iterations++;
                if ($items[$j] < $items[$minIndex]) {
                    $minIndex = $j;
                }
            }

            // Swap the found minimum into position $i
            if ($minIndex !== $i) {
                [$items[$i], $items[$minIndex]] = [$items[$minIndex], $items[$i]];
            }
        }

        return ['sorted' => $items, 'iterations' => $iterations];
    }

    /**
     * Insertion sort: build the sorted portion one element at a time by
     * shifting elements right to make room for the current key.
     *
     * Particularly efficient on nearly-sorted data (approaches O(n)).
     * Iteration count: counts every shift (comparison + move) in the inner loop.
     *
     * @param array $items Unsorted numerically indexed array.
     * @return array       ['sorted' => [...], 'iterations' => int]
     */
    public function insertionSort(array $items): array
    {
        $n          = count($items);
        $iterations = 0;

        for ($i = 1; $i < $n; $i++) {
            $key = $items[$i];
            $j   = $i - 1;

            while ($j >= 0 && $items[$j] > $key) {
                $iterations++;
                $items[$j + 1] = $items[$j];
                $j--;
            }

            $items[$j + 1] = $key;
        }

        return ['sorted' => $items, 'iterations' => $iterations];
    }
}