<?php

$wyrazenia_ONP = [
    "5 2 + 3 *",
    "15 7 1 1 + - / 3 * 2 1 1 + + -",
    "4 13 5 / +",
    "2 3 + 4 * 5 -",
    "100 50 25 / -",
];

$napisy_nawiasy = [
    "[({()})]",
    "((())",
    "{[()]}",
    "([)]",
    "",
];

function s_push(array &$stos, $val): void {
    array_splice($stos, count($stos), 0, [$val]);
}

function s_pop(array &$stos) {
    if (empty($stos)) return null;
    $top = $stos[count($stos) - 1];
    array_splice($stos, -1, 1);
    return $top;
}

function s_peek(array $stos) {
    if (empty($stos)) return null;
    return $stos[count($stos) - 1];
}

$bufor = [];
$pos = 0;

foreach ($wyrazenia_ONP as $idx => $onp) {
    $nawiasy = $napisy_nawiasy[$idx];

    $stos_nawiasy = [];
    $is_ok = true;
    $pary = [')' => '(', ']' => '[', '}' => '{'];

    $len = mb_strlen($nawiasy, 'UTF-8');
    for ($i = 0; $i < $len; $i++) {
        $char = mb_substr($nawiasy, $i, 1, 'UTF-8');

        if (in_array($char, ['(', '[', '{'])) {
            s_push($stos_nawiasy, $char);
        } elseif (isset($pary[$char])) {
            if (empty($stos_nawiasy)) {
                $is_ok = false;
                break;
            }
            $top = s_pop($stos_nawiasy);
            if ($top !== $pary[$char]) {
                $is_ok = false;
                break;
            }
        }
    }

    if (!empty($stos_nawiasy)) {
        $is_ok = false;
    }

    $stos_onp = [];
    $tokens = explode(' ', $onp);

    foreach ($tokens as $token) {
        if (is_numeric($token)) {
            s_push($stos_onp, (float)$token);
        } else {
            $b = s_pop($stos_onp);
            $a = s_pop($stos_onp);

            if ($token === '+') s_push($stos_onp, $a + $b);
            elseif ($token === '-') s_push($stos_onp, $a - $b);
            elseif ($token === '*') s_push($stos_onp, $a * $b);
            elseif ($token === '/') s_push($stos_onp, $a / $b);
        }
    }

    $wynik = s_pop($stos_onp);

    $bufor[$pos % 5] = $wynik;
    $pos++;

    $nr = $idx + 1;

    $naw_str = '"' . $nawiasy . '":';
    $naw_pad = $naw_str . str_repeat(' ', max(0, 11 - mb_strlen($naw_str, 'UTF-8')));

    if ($is_ok) {
        $status_pad = "OK   ";
    } else {
        $status_pad = "BŁĄD ";
    }

    $onp_str = 'ONP "' . $onp . '"';
    $onp_pad = $onp_str . str_repeat(' ', max(0, 36 - mb_strlen($onp_str, 'UTF-8')));

    echo "[{$nr}] Nawiasy {$naw_pad} {$status_pad} | {$onp_pad} = {$wynik}\n";
}

echo "\nBufor cykliczny (ostatnie 5 wyników): [" . implode(", ", $bufor) . "]\n";

?><?php
