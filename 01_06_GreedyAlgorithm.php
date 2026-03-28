<?php

$zadania = [
    ["id"=>1,  "nazwa"=>"T01", "start"=>480,  "koniec"=>600],
    ["id"=>2,  "nazwa"=>"T02", "start"=>510,  "koniec"=>720],
    ["id"=>3,  "nazwa"=>"T03", "start"=>540,  "koniec"=>660],
    ["id"=>4,  "nazwa"=>"T04", "start"=>600,  "koniec"=>690],
    ["id"=>5,  "nazwa"=>"T05", "start"=>660,  "koniec"=>780],
    ["id"=>6,  "nazwa"=>"T06", "start"=>690,  "koniec"=>840],
    ["id"=>7,  "nazwa"=>"T07", "start"=>720,  "koniec"=>810],
    ["id"=>8,  "nazwa"=>"T08", "start"=>780,  "koniec"=>900],
    ["id"=>9,  "nazwa"=>"T09", "start"=>840,  "koniec"=>960],
    ["id"=>10, "nazwa"=>"T10", "start"=>480,  "koniec"=>540],
    ["id"=>11, "nazwa"=>"T11", "start"=>570,  "koniec"=>630],
    ["id"=>12, "nazwa"=>"T12", "start"=>750,  "koniec"=>870],
    ["id"=>13, "nazwa"=>"T13", "start"=>900,  "koniec"=>990],
    ["id"=>14, "nazwa"=>"T14", "start"=>495,  "koniec"=>555],
    ["id"=>15, "nazwa"=>"T15", "start"=>870,  "koniec"=>930],
];

function minutyNaCzas(int $m): string {
    $godz = floor($m / 60);
    $min = $m % 60;
    return $godz . ":" . str_pad($min, 2, "0", STR_PAD_LEFT);
}

$zadaniaJednaSala = $zadania;
usort($zadaniaJednaSala, function($a, $b) {
    return $a['koniec'] <=> $b['koniec'];
});

$wybraneJednaSala = [];
$ostatniKoniec = 0;

foreach ($zadaniaJednaSala as $z) {
    if ($z['start'] >= $ostatniKoniec) {
        $wybraneJednaSala[] = $z;
        $ostatniKoniec = $z['koniec'];
    }
}

echo "Algorytm zachłanny (jedna sala):\n";
$nazwyWybranych = array_column($wybraneJednaSala, 'nazwa');
echo "  Wybrane zadania (" . count($wybraneJednaSala) . "): " . implode(", ", $nazwyWybranych) . "\n";

$kolejnoscArr = [];
foreach ($wybraneJednaSala as $z) {
    $kolejnoscArr[] = $z['nazwa'] . "(" . minutyNaCzas($z['start']) . "–" . minutyNaCzas($z['koniec']) . ")";
}
echo "  Kolejność decyzji: " . implode(" -> ", $kolejnoscArr) . "\n\n";

$maxKolizji = -1;
$najbardziejKonfliktowe = "";

foreach ($zadania as $zA) {
    $liczbaKolizji = 0;
    foreach ($zadania as $zB) {
        if ($zA['id'] === $zB['id']) continue;

        $maxStart = max($zA['start'], $zB['start']);
        $minKoniec = min($zA['koniec'], $zB['koniec']);

        if ($maxStart < $minKoniec) {
            $liczbaKolizji++;
        }
    }

    if ($liczbaKolizji > $maxKolizji) {
        $maxKolizji = $liczbaKolizji;
        $najbardziejKonfliktowe = $zA['nazwa'];
    }
}

echo "Konflikty:\n";
echo "  Najbardziej konfliktowe: {$najbardziejKonfliktowe} ({$maxKolizji} kolizji z innymi zadaniami)\n\n";

$zadaniaWieleSal = $zadania;
usort($zadaniaWieleSal, function($a, $b) {
    return $a['start'] <=> $b['start'];
});

$sale = [];

foreach ($zadaniaWieleSal as $z) {
    $przypisano = false;

    foreach ($sale as $idx => &$sala) {
        $ostatnieZadanieWSali = end($sala);
        if ($ostatnieZadanieWSali['koniec'] <= $z['start']) {
            $sala[] = $z;
            $przypisano = true;
            break;
        }
    }
    unset($sala);

    if (!$przypisano) {
        $sale[] = [$z];
    }
}

echo "Minimalna liczba sal: " . count($sale) . "\n";
foreach ($sale as $idx => $sala) {
    $nr = $idx + 1;
    $zadaniaStrArr = [];
    foreach ($sala as $z) {
        $zadaniaStrArr[] = $z['nazwa'] . "(" . minutyNaCzas($z['start']) . "–" . minutyNaCzas($z['koniec']) . ")";
    }
    echo "  Sala {$nr}: " . implode(", ", $zadaniaStrArr) . "\n";
}

?>