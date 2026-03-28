<?php

$transakcje = [
        ["id"=>1,  "data"=>"2024-01-15","kategoria"=>"Elektronika","kwota"=>1200.00],
        ["id"=>2,  "data"=>"2024-01-22","kategoria"=>"Dom",        "kwota"=>350.00],
        ["id"=>3,  "data"=>"2024-02-03","kategoria"=>"Elektronika","kwota"=>800.00],
        ["id"=>4,  "data"=>"2024-02-14","kategoria"=>"Odzież",     "kwota"=>250.00],
        ["id"=>5,  "data"=>"2024-02-28","kategoria"=>"Dom",        "kwota"=>420.00],
        ["id"=>6,  "data"=>"2024-03-05","kategoria"=>"Elektronika","kwota"=>1500.00],
        ["id"=>7,  "data"=>"2024-03-12","kategoria"=>"Odzież",     "kwota"=>180.00],
        ["id"=>8,  "data"=>"2024-03-19","kategoria"=>"Dom",        "kwota"=>290.00],
        ["id"=>9,  "data"=>"2024-01-08","kategoria"=>"Odzież",     "kwota"=>310.00],
        ["id"=>10, "data"=>"2024-01-30","kategoria"=>"Elektronika","kwota"=>950.00],
        ["id"=>11, "data"=>"2024-02-10","kategoria"=>"Dom",        "kwota"=>600.00],
        ["id"=>12, "data"=>"2024-03-25","kategoria"=>"Odzież",     "kwota"=>430.00],
        ["id"=>13, "data"=>"2024-01-18","kategoria"=>"Elektronika","kwota"=>2100.00],
        ["id"=>14, "data"=>"2024-02-22","kategoria"=>"Dom",        "kwota"=>175.00],
        ["id"=>15, "data"=>"2024-03-08","kategoria"=>"Elektronika","kwota"=>670.00],
        ["id"=>16, "data"=>"2024-01-25","kategoria"=>"Odzież",     "kwota"=>520.00],
        ["id"=>17, "data"=>"2024-02-17","kategoria"=>"Elektronika","kwota"=>1350.00],
        ["id"=>18, "data"=>"2024-03-14","kategoria"=>"Dom",        "kwota"=>480.00],
        ["id"=>19, "data"=>"2024-01-12","kategoria"=>"Dom",        "kwota"=>230.00],
        ["id"=>20, "data"=>"2024-02-05","kategoria"=>"Odzież",     "kwota"=>390.00],
];

$pivot = [];
$stats = [];
$miesioce_mapa = ['01' => 'Styczeń', '02' => 'Luty', '03' => 'Marzec'];

foreach ($transakcje as $t) {
    $kat = $t['kategoria'];
    $miesiac_num = substr($t['data'], 5, 2);
    $miesiac_nazwa = $miesioce_mapa[$miesiac_num];
    $kwota = $t['kwota'];

    if (!isset($pivot[$kat])) {
        $pivot[$kat] = ['Styczeń' => 0, 'Luty' => 0, 'Marzec' => 0];
    }
    $pivot[$kat][$miesiac_nazwa] += $kwota;

    if (!isset($stats[$kat])) {
        $stats[$kat] = [];
    }
    $stats[$kat][] = $kwota;
}

ksort($pivot);

printf("%-14s | %8s | %8s | %8s\n", "Kategoria", "Styczeń", "Luty", "Marzec");
echo str_repeat("-", 49) . "\n";

foreach ($pivot as $kat => $miesiace) {
    printf("%-14s | %8.2f | %8.2f | %8.2f\n",
            $kat,
            $miesiace['Styczeń'],
            $miesiace['Luty'],
            $miesiace['Marzec']
    );
}
echo "\n";

echo "Odchylenia standardowe (σ):\n";

$max_sigma = -1;
$max_sigma_kat = "";

foreach ($stats as $kat => $kwoty) {
    $n = count($kwoty);

    $suma = array_sum($kwoty);
    $srednia = $suma / $n;

    $suma_kwadratow_roznic = 0;
    foreach ($kwoty as $x) {
        $suma_kwadratow_roznic += pow($x - $srednia, 2);
    }

    $wariancja = $suma_kwadratow_roznic / $n;
    $sigma = sqrt($wariancja);

    if ($sigma > $max_sigma) {
        $max_sigma = $sigma;
        $max_sigma_kat = $kat;
    }

    printf("  %-10s : σ=%-6.2f (n=%d, avg=%-7.2f zł)\n",
            $kat, $sigma, $n, $srednia
    );
}

echo "\nKategoria o największej zmienności: {$max_sigma_kat} (σ=" . number_format($max_sigma, 2, '.', '') . ")\n";

?>