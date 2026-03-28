<?php

function mergeSort(array $arr, int &$comparisons): array {
    if (count($arr) <= 1) {
        return $arr;
    }

    $mid = (int)(count($arr) / 2);
    $left = array_slice($arr, 0, $mid);
    $right = array_slice($arr, $mid);

    $left = mergeSort($left, $comparisons);
    $right = mergeSort($right, $comparisons);

    return merge($left, $right, $comparisons);
}

function merge(array $left, array $right, int &$comparisons): array {
    $result = [];

    while (count($left) > 0 && count($right) > 0) {
        $comparisons++;

        if ($left[0] <= $right[0]) {
            $result[] = array_shift($left);
        } else {
            $result[] = array_shift($right);
        }
    }

    return array_merge($result, $left, $right);
}

function formatArray(array $arr): string {
    if (count($arr) > 15) {
        $firstElements = array_slice($arr, 0, 3);
        return "[" . implode(", ", $firstElements) . ", ..., " . end($arr) . "]";
    }
    return "[" . implode(", ", $arr) . "]";
}

$tablice = [
    [5, 3, 8, 1, 9, 2],
    [38, 27, 43, 3, 9, 82, 10, 15],
    [64, 25, 12, 22, 11, 90, 3, 47, 71, 38, 55, 8],
    [25, 24, 23, 22, 21, 20, 19, 18, 17, 16, 15, 14, 13, 12, 11, 10, 9, 8, 7, 6, 5, 4, 3, 2, 1],
];

foreach ($tablice as $index => $arr) {
    $n = count($arr);
    $comparisons = 0;

    $sorted = mergeSort($arr, $comparisons);

    $k = $comparisons / ($n * log($n, 2));
    $k_formatted = number_format($k, 3, '.', '');

    $we_str = formatArray($arr);
    $wy_str = formatArray($sorted);

    if ($n == 25) {
        echo "n={$n} | (malejący {$n}..1 - najtrudniejszy przypadek)\n";
    } else {
        $we_str = str_pad("Wejście: " . $we_str, 40);
        echo "n=" . str_pad($n, 2) . " | {$we_str}\n";
    }

    echo "     | Wyjście: {$wy_str}\n";
    echo "     | Porównania: {$comparisons} | K: {$k_formatted}\n\n";
}

$testArr = $tablice[0];
$dummyComparisons = 0;

$mySorted = mergeSort($testArr, $dummyComparisons);

$phpSorted = $testArr;
sort($phpSorted);

echo "Weryfikacja z sort(): ";
if ($mySorted === $phpSorted) {
    echo "ZGODNA\n";
} else {
    echo "NIEZGODNA\n";
}

?>