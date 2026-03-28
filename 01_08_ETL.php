<?php

$rekordy = [
    ["id"=>1,  "imie"=>"anna",    "wiek"=>"25",  "email"=>"anna@test.com",   "wynik"=>92.5],
    ["id"=>2,  "imie"=>"Bartosz", "wiek"=>"abc", "email"=>"bartosz@test.com","wynik"=>78.0],
    ["id"=>3,  "imie"=>"celina",  "wiek"=>"31",  "email"=>"celina@test.com", "wynik"=>105.0],
    ["id"=>4,  "imie"=>"Dawid",   "wiek"=>"45",  "email"=>"",               "wynik"=>66.5],
    ["id"=>5,  "imie"=>"EWA",     "wiek"=>"28",  "email"=>"ewa@test.com",    "wynik"=>88.0],
    ["id"=>6,  "imie"=>"filip",   "wiek"=>"130", "email"=>"filip@test.com",  "wynik"=>74.0],
    ["id"=>7,  "imie"=>"Grażyna", "wiek"=>"52",  "email"=>"anna@test.com",   "wynik"=>91.0],
    ["id"=>8,  "imie"=>"Henryk",  "wiek"=>"19",  "email"=>"henryk@test.com", "wynik"=>-5.0],
    ["id"=>9,  "imie"=>"irena",   "wiek"=>"37",  "email"=>"irena@test.com",  "wynik"=>83.5],
    ["id"=>10, "imie"=>"JANEK",   "wiek"=>"22",  "email"=>"janek@test.com",  "wynik"=>55.0],
    ["id"=>11, "imie"=>"Kasia",   "wiek"=>"29",  "email"=>"kasia@test.com",  "wynik"=>97.0],
    ["id"=>12, "imie"=>"Leon",    "wiek"=>"41",  "email"=>"leon@test.com",   "wynik"=>62.0],
    ["id"=>13, "imie"=>"Marta",   "wiek"=>"0",   "email"=>"marta@test.com",  "wynik"=>79.5],
    ["id"=>14, "imie"=>"norbert", "wiek"=>"33",  "email"=>"norbert@test.com","wynik"=>86.0],
    ["id"=>15, "imie"=>"Ola",     "wiek"=>"26",  "email"=>"ola@test.com",    "wynik"=>91.0],
];

function waliduj(array $dane): array {
    $wynik = ['valid' => [], 'rejected' => []];
    $widziane_emaile = [];

    foreach ($dane as $r) {
        $powod = null;
        $id = $r['id'];
        $imie = $r['imie'];

        if (!is_numeric($r['wiek']) || strpos($r['wiek'], '.') !== false) {
            $powod = "nieprawidłowy wiek '{$r['wiek']}'";
        } else {
            $wiek = (int)$r['wiek'];
            if ($wiek < 1 || $wiek > 120) {
                $powod = "nieprawidłowy wiek '{$r['wiek']}'";
            }
        }

        if ($powod === null) {
            $wynik_val = (float)$r['wynik'];
            if ($wynik_val < 0.0 || $wynik_val > 100.0) {
                $powod = "wynik poza zakresem [0-100]: " . sprintf("%.1f", $wynik_val);
            }
        }

        if ($powod === null) {
            $email = trim($r['email']);
            if ($email === "") {
                $powod = "pusty email";
            } elseif (in_array($email, $widziane_emaile)) {
                $powod = "duplikat email '{$email}'";
            } else {
                $widziane_emaile[] = $email;
            }
        }

        if ($powod !== null) {
            $wynik['rejected'][] = ['id' => $id, 'imie' => $imie, 'powod' => $powod];
        } else {
            $wynik['valid'][] = $r;
        }
    }
    return $wynik;
}

function transformuj(array $dane): array {
    $wynik = [];
    foreach ($dane as $r) {
        $nowy_rekord = $r;
        $nowy_rekord['imie'] = mb_convert_case(mb_strtolower($r['imie'], 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
        $nowy_rekord['wiek'] = (int)$r['wiek'];
        $nowy_rekord['wynik'] = (float)$r['wynik'];
        $nowy_rekord['email'] = trim($r['email']);
        $wynik[] = $nowy_rekord;
    }
    return $wynik;
}

$etap1 = waliduj($rekordy);
$etap2 = transformuj($etap1['valid']);

echo "=== Etap E: Walidacja ===\n";
echo "Odrzucone rekordy (" . count($etap1['rejected']) . "):\n";
foreach ($etap1['rejected'] as $rej) {
    printf(" - ID %-2s (%s): %s\n", $rej['id'], $rej['imie'], $rej['powod']);
}
echo "\n";

echo "=== Etap L: Finalna baza (" . count($etap2) . " rekordów) ===\n";
printf("%-10s | %4s | %-16s | %5s | Ocena\n", "Imię", "Wiek", "Email", "Wynik");
echo str_repeat("-", 49) . "\n";

$statystyki = ['A' => ['ile' => 0, 'suma' => 0], 'B' => ['ile' => 0, 'suma' => 0], 'C' => ['ile' => 0, 'suma' => 0], 'D' => ['ile' => 0, 'suma' => 0]];

foreach ($etap2 as $r) {
    $w = $r['wynik'];
    if ($w >= 90) $ocena = 'A';
    elseif ($w >= 75) $ocena = 'B';
    elseif ($w >= 60) $ocena = 'C';
    else $ocena = 'D';

    $statystyki[$ocena]['ile']++;
    $statystyki[$ocena]['suma'] += $w;

    printf("%-10s | %4d | %-16s | %5.1f | %s\n", $r['imie'], $r['wiek'], $r['email'], $w, $ocena);
}
echo "\n";

echo "Rozkład ocen:\n";
foreach (['A', 'B', 'C', 'D'] as $o) {
    if ($statystyki[$o]['ile'] > 0) {
        $srednia = $statystyki[$o]['suma'] / $statystyki[$o]['ile'];
        printf("  %s: %d studentów, średnia: %.1f%%\n", $o, $statystyki[$o]['ile'], $srednia);
    }
}

?>