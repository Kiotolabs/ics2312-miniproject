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
        foreach ($items as $index => $item) {
            if ($item === $target) {
                return $index; // Found it, return the index immediately
            }
        }
        
        return -1; // Not found
    }

    /**
     * Search a pre-sorted array using the binary search algorithm.
     */
    public function binarySearch(array $items, int|string $target): int
    {
        $low = 0;
        $high = count($items) - 1;

        while ($low <= $high) {
            // Compute the middle index
            $mid = (int) floor(($low + $high) / 2);

            if ($items[$mid] === $target) {
                return $mid; // Found it
            }
            
            if ($items[$mid] < $target) {
                // Target must be in the right half
                $low = $mid + 1;
            } else {
                // Target must be in the left half
                $high = $mid - 1;
            }
        }

        return -1; // Not found
    }

    /**
     * Sort an array in ascending order using bubble sort and count loop iterations.
     */
    public function bubbleSort(array $items): array
    {
        $iterations = 0;
        $n = count($items);

        for ($i = 0; $i < $n - 1; $i++) {
            $swapped = false;
            
            // The last $i elements are already sorted, no need to check them
            for ($j = 0; $j < $n - $i - 1; $j++) {
                $iterations++; // Counting this comparison
                
                if ($items[$j] > $items[$j + 1]) {
                    // Swap the elements
                    $temp = $items[$j];
                    $items[$j] = $items[$j + 1];
                    $items[$j + 1] = $temp;
                    $swapped = true;
                }
            }
            
            // If no elements were swapped in this pass, the array is already sorted
            if (!$swapped) {
                break;
            }
        }

        return ['sorted' => $items, 'iterations' => $iterations];
    }

    /**
     * Sort an array in ascending order using selection sort and count loop iterations.
     */
    public function selectionSort(array $items): array
    {
        $iterations = 0;
        $n = count($items);

        for ($i = 0; $i < $n - 1; $i++) {
            $minIndex = $i;
            
            // Find the minimum element in the remaining unsorted array
            for ($j = $i + 1; $j < $n; $j++) {
                $iterations++; // Counting this comparison
                
                if ($items[$j] < $items[$minIndex]) {
                    $minIndex = $j;
                }
            }
            
            // Swap the found minimum element with the first element of the unsorted part
            if ($minIndex !== $i) {
                $temp = $items[$i];
                $items[$i] = $items[$minIndex];
                $items[$minIndex] = $temp;
            }
        }

        return ['sorted' => $items, 'iterations' => $iterations];
    }

    /**
     * Sort an array in ascending order using insertion sort and count loop iterations.
     */
    public function insertionSort(array $items): array
    {
        $iterations = 0;
        $n = count($items);

        for ($i = 1; $i < $n; $i++) {
            $key = $items[$i];
            $j = $i - 1;

            // Move elements of items[0..i-1], that are greater than key, to one position ahead
            while ($j >= 0) {
                $iterations++; // Counting this comparison
                
                if ($items[$j] > $key) {
                    $items[$j + 1] = $items[$j];
                    $j--;
                } else {
                    break; // Stop if we've found the insertion point
                }
            }
            
            $items[$j + 1] = $key;
        }

        return ['sorted' => $items, 'iterations' => $iterations];
    }
}
