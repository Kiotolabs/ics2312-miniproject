<?php

declare(strict_types=1);

namespace App;

class SearchSorter
{
    /**
     * Perform a linear search to find an element in an array.
     */
    public function linearSearch(array $array, mixed $target): int
    {
        $values = array_values($array);
        foreach ($values as $index => $value) {
            if ($value === $target) {
                return (int) $index;
            }
        }
        return -1;
    }

    /**
     * Perform a binary search on a sorted array.
     */
    public function binarySearch(array $array, mixed $target): int
    {
        $list = array_values($array);
        $low = 0;
        $high = count($list) - 1;

        while ($low <= $high) {
            $mid = $low + (int)(($high - $low) / 2);

            if ($list[$mid] === $target) {
                return $mid;
            }

            if ($list[$mid] < $target) {
                $low = $mid + 1;
            } else {
                $high = $mid - 1;
            }
        }

        return -1;
    }

    /**
     * Sort an array in ascending order using the bubble sort algorithm.
     */
    public function bubbleSort(array $array): array
    {
        $values = array_values($array);
        $n = count($values);
        $iterations = 0;
        
        for ($i = 0; $i < $n - 1; $i++) {
            for ($j = 0; $j < $n - $i - 1; $j++) {
                $iterations++;
                if ($values[$j] > $values[$j + 1]) {
                    $temp = $values[$j];
                    $values[$j] = $values[$j + 1];
                    $values[$j + 1] = $temp;
                }
            }
        }
        
        return [
            'sorted' => $values,
            'iterations' => $iterations
        ];
    }

    /**
     * Sort an array in ascending order using the selection sort algorithm.
     */
    public function selectionSort(array $array): array
    {
        $values = array_values($array);
        $n = count($values);
        $iterations = 0;

        for ($i = 0; $i < $n - 1; $i++) {
            $minIndex = $i;
            for ($j = $i + 1; $j < $n; $j++) {
                $iterations++;
                if ($values[$j] < $values[$minIndex]) {
                    $minIndex = $j;
                }
            }
            if ($minIndex !== $i) {
                $temp = $values[$i];
                $values[$i] = $values[$minIndex];
                $values[$minIndex] = $temp;
            }
        }

        return [
            'sorted' => $values,
            'iterations' => $iterations
        ];
    }

    /**
     * Sort an array in ascending order using the insertion sort algorithm.
     */
    public function insertionSort(array $array): array
    {
        $values = array_values($array);
        $n = count($values);
        $iterations = 0;

        for ($i = 1; $i < $n; $i++) {
            $key = $values[$i];
            $j = $i - 1;

            while ($j >= 0) {
                $iterations++;
                if ($values[$j] > $key) {
                    $values[$j + 1] = $values[$j];
                    $j--;
                } else {
                    break;
                }
            }
            $values[$j + 1] = $key;
        }

        return [
            'sorted' => $values,
            'iterations' => $iterations
        ];
    }
}