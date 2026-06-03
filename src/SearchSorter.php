<?php

class SearchSorter
{
    /**
     * Linear search for a target in an array
     * 
     * @param array $items Indexed array to search
     * @param int|string $target Value to find
     * @return int Index of target, or -1 if not found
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
     * Binary search for a target in a sorted array
     * 
     * @param array $items Ascending sorted array to search
     * @param int|string $target Value to find
     * @return int Index of target, or -1 if not found
     */
    public function binarySearch(array $items, int|string $target): int
    {
        $left = 0;
        $right = count($items) - 1;

        while ($left <= $right) {
            $mid = (int)(($left + $right) / 2);

            if ($items[$mid] === $target) {
                return $mid;
            }

            if ($items[$mid] < $target) {
                $left = $mid + 1;
            } else {
                $right = $mid - 1;
            }
        }

        return -1;
    }

    /**
     * Bubble sort implementation with iteration count
     * 
     * @param array $items Array to sort
     * @return array ['sorted' => sortedArray, 'iterations' => count]
     */
    public function bubbleSort(array $items): array
    {
        $n = count($items);
        $iterations = 0;

        for ($i = 0; $i < $n - 1; $i++) {
            $swapped = false;
            for ($j = 0; $j < $n - $i - 1; $j++) {
                $iterations++;
                if ($items[$j] > $items[$j + 1]) {
                    // Swap
                    $temp = $items[$j];
                    $items[$j] = $items[$j + 1];
                    $items[$j + 1] = $temp;
                    $swapped = true;
                }
            }
            // Optimization: if no swaps, array is sorted
            if (!$swapped) {
                break;
            }
        }

        return ['sorted' => $items, 'iterations' => $iterations];
    }

    /**
     * Selection sort implementation with iteration count
     * 
     * @param array $items Array to sort
     * @return array ['sorted' => sortedArray, 'iterations' => count]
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

            // Swap if needed
            if ($minIndex !== $i) {
                $temp = $items[$i];
                $items[$i] = $items[$minIndex];
                $items[$minIndex] = $temp;
            }
        }

        return ['sorted' => $items, 'iterations' => $iterations];
    }

    /**
     * Insertion sort implementation with iteration count
     * 
     * @param array $items Array to sort
     * @return array ['sorted' => sortedArray, 'iterations' => count]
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
            $iterations++;
            $items[$j + 1] = $key;
        }

        return ['sorted' => $items, 'iterations' => $iterations];
    }
}
