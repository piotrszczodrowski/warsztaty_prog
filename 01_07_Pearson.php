<?php

$oceny = [
    "Anna"    => [5, 4, null, 2, null, 3, 4, 5],
    "Bartek"  => [4, 5, 3, null, 2, 4, null, 4],
    "Celina"  => [5, 3, null, 3, null, 4, 5, null],
    "Dawid"   => [2, null, 4, 5, 3, null, 2, 3],
    "Ewa"     => [null, 4, 3, null, 5, 3, 4, 2],
    "Filip"   => [3, 5, 4, 2, null, 5, null, 4],
    "Grażyna" => [5, null, 2, 4, 3, 2, 5, null],
];

$produkty = ["Laptop", "Monitor", "Klawiatura", "Mysz", "Słuchawki", "Kamera", "Tablet", "Głośnik"];

function pearson(array $a, array $b): float {
    $sa = [];
    $sb = [];

    for ($i = 0; $i < 8; $i++) {
        if ($a[$i] !== null && $b[$i] !== null) {
            $sa[] = $a[$i];
            $sb[] = $b[$i];
        }
    }

    $n = count($sa);
    if ($n < 2) return 0.0;

    $ma = array_sum($sa) / $n;
    $mb = array_sum($sb) / $n;

    $num = 0.0;
    $da = 0.0;
    $db = 0.0;

    for ($i = 0; $i < $n; $i++) {
        $num += ($sa[$i] - $ma) * ($sb[$i] - $mb);
        $da += pow($sa[$i] - $ma, 2);
        $db += pow($sb[$i] - $mb, 2);
    }

    if ($da == 0 || $db == 0) return 0.0;
    return $num / sqrt($da * $db);
}

$sims = [];
$anna = $oceny["Anna"];

foreach ($oceny as $u => $r) {
    if ($u === "Anna") continue;
    $sims[$u] = pearson($anna, $r);
}

arsort($sims);

echo "Podobieństwo Pearsona dla Anny:\n";
foreach ($sims as $u => $s) {
    $n_len = mb_strlen($u, 'UTF-8');
    $spaces = str_repeat(" ", max(0, 8 - $n_len));
    $sign = $s >= 0 ? " " : "";
    $val = sprintf("%.4f", $s);
    echo "  {$u}:{$spaces}{$sign}{$val}\n";
}
echo "\n";

$knn = array_slice($sims, 0, 3, true);
$k_strs = [];
foreach ($knn as $u => $s) {
    $k_strs[] = sprintf("%s(%.4f)", $u, $s);
}
echo "k=3 sąsiedzi Anny: " . implode(", ", $k_strs) . "\n\n";

$preds = [];
for ($i = 0; $i < 8; $i++) {
    if ($anna[$i] === null) {
        $num = 0.0;
        $den = 0.0;
        foreach ($knn as $u => $s) {
            if ($oceny[$u][$i] !== null) {
                $num += $s * $oceny[$u][$i];
                $den += abs($s);
            }
        }
        if ($den > 0) {
            $preds[$i] = $num / $den;
        }
    }
}

arsort($preds);

echo "Rekomendacje dla Anny (produkty nieocenione):\n";
$i = 1;
foreach ($preds as $pid => $pred) {
    $p_name = $produkty[$pid];
    $p_len = mb_strlen($p_name, 'UTF-8');
    $p_pad = str_repeat(" ", max(0, 11 - $p_len));
    echo "  {$i}. {$p_name}{$p_pad} - przewidywana ocena: " . sprintf("%.2f", $pred) . "\n";
    $i++;
}
echo "\n";

echo "Zimny start (Hania, 1 ocena):\n";
echo "  Za mało wspólnych ocen z innymi użytkownikami – brak wiarygodnych korelacji.\n";
echo "  Strategia: rekomenduj najpopularniejsze produkty (najwyższa średnia ocen wśród wszystkich).\n";

?>