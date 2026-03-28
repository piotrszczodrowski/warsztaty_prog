<?php

function sito(int $n): array {
    $A = array_fill(0, $n + 1, true);

    $A[0] = false;
    $A[1] = false;

    $limit = (int)sqrt($n);
    for ($i = 2; $i <= $limit; $i++) {
        if ($A[$i]) {
            for ($j = $i * $i; $j <= $n; $j += $i) {
                $A[$j] = false;
            }
        }
    }

    $primes = [];
    foreach ($A as $index => $isPrime) {
        if ($isPrime) {
            $primes[] = $index;
        }
    }

    return $primes;
}

$primes100 = sito(100);
echo "Liczby pierwsze [1-100] (bloki po 10):\n";

$chunks = array_chunk($primes100, 10);
foreach ($chunks as $chunk) {
    echo "[" . implode(", ", $chunk) . "]\n";
}
echo "\n";

echo "Gęstość liczb pierwszych:\n";
$ranges = [
    [1, 100], [101, 200], [201, 300], [301, 400], [401, 500]
];
$primes500 = sito(500);

foreach ($ranges as $range) {
    $a = $range[0];
    $b = $range[1];

    $count = 0;
    foreach ($primes500 as $p) {
        if ($p >= $a && $p <= $b) {
            $count++;
        }
    }

    $mid = ($a + $b) / 2;
    $range_length = $b - $a + 1;

    $theoretical = $range_length / log($mid);

    $theor_fmt = number_format($theoretical, 1, '.', '');

    $range_str = str_pad("[{$a}-{$b}]:", 10);
    $count_str = str_pad($count, 2, " ", STR_PAD_LEFT);

    echo "Przedział {$range_str} {$count_str} (teoretycznie: ~{$theor_fmt})\n";
}
echo "\n";

$primes200 = sito(200);
$isPrimeMap = array_flip($primes200);

$maxPairsCount = 0;
$numberWithMaxPairs = 0;

for ($n = 4; $n <= 200; $n += 2) {
    $pairsCount = 0;

    for ($p = 2; $p <= $n / 2; $p++) {
        if (isset($isPrimeMap[$p]) && isset($isPrimeMap[$n - $p])) {
            $pairsCount++;
        }
    }

    if ($pairsCount > $maxPairsCount) {
        $maxPairsCount = $pairsCount;
        $numberWithMaxPairs = $n;
    }
}

echo "Goldbach - najwięcej par w [4, 200]: Liczba {$numberWithMaxPairs} ({$maxPairsCount} par)\n";

$pairs30 = [];
$n = 30;
for ($p = 2; $p <= $n / 2; $p++) {
    if (isset($isPrimeMap[$p]) && isset($isPrimeMap[$n - $p])) {
        $p2 = $n - $p;
        $pairs30[] = "[{$p}+{$p2}]";
    }
}
echo "Pary Goldbacha dla 30: " . implode(", ", $pairs30) . "\n";

?>