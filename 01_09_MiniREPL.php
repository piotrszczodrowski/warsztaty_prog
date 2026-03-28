<?php

$dane = [];
$historia = [];

function printArray(array $arr): void {
    echo "[" . implode(", ", $arr) . "]\n";
}

function parseNumber(string $val) {
    if (is_numeric($val)) {
        return strpos($val, '.') !== false ? (float)$val : (int)$val;
    }
    return $val;
}

while (true) {
    $linia = readline(">> ");
    if ($linia === false || trim($linia) === '') {
        continue;
    }

    $czesci = explode(' ', trim($linia));
    $polecenie = strtolower($czesci[0]);
    $args = array_slice($czesci, 1);
    $sukces = true;

    switch ($polecenie) {
        case 'push':
            if (!isset($args[0])) {
                echo "Brak argumentu dla: push\n";
                $sukces = false;
                break;
            }
            $dane[] = parseNumber($args[0]);
            printArray($dane);
            break;

        case 'pop':
            if (!empty($dane)) {
                echo array_pop($dane) . "\n";
            }
            break;

        case 'insert':
            if (!isset($args[0]) || !isset($args[1])) {
                echo "Brak argumentu dla: insert\n";
                $sukces = false;
                break;
            }
            array_splice($dane, (int)$args[0], 0, [parseNumber($args[1])]);
            printArray($dane);
            break;

        case 'delete':
            if (!isset($args[0])) {
                echo "Brak argumentu dla: delete\n";
                $sukces = false;
                break;
            }
            array_splice($dane, (int)$args[0], 1);
            printArray($dane);
            break;

        case 'sort':
            sort($dane);
            printArray($dane);
            break;

        case 'rsort':
            rsort($dane);
            printArray($dane);
            break;

        case 'filter':
            if (!isset($args[0]) || !isset($args[1])) {
                echo "Brak argumentu dla: filter\n";
                $sukces = false;
                break;
            }
            $op = $args[0];
            $val = parseNumber($args[1]);
            $filtered = [];
            foreach ($dane as $item) {
                $check = false;
                if ($op === '>') $check = $item > $val;
                elseif ($op === '<') $check = $item < $val;
                elseif ($op === '>=') $check = $item >= $val;
                elseif ($op === '<=') $check = $item <= $val;
                elseif ($op === '==') $check = $item == $val;
                elseif ($op === '!=') $check = $item != $val;
                if ($check) $filtered[] = $item;
            }
            $dane = $filtered;
            printArray($dane);
            break;

        case 'unique':
            $dane = array_values(array_unique($dane));
            printArray($dane);
            break;

        case 'reverse':
            $dane = array_reverse($dane);
            printArray($dane);
            break;

        case 'chunk':
            if (!isset($args[0])) {
                echo "Brak argumentu dla: chunk\n";
                $sukces = false;
                break;
            }
            $chunks = array_chunk($dane, (int)$args[0]);
            foreach ($chunks as $i => $chunk) {
                echo "Chunk " . ($i + 1) . ": ";
                printArray($chunk);
            }
            break;

        case 'slice':
            if (!isset($args[0]) || !isset($args[1])) {
                echo "Brak argumentu dla: slice\n";
                $sukces = false;
                break;
            }
            $sliced = array_slice($dane, (int)$args[0], (int)$args[1]);
            printArray($sliced);
            break;

        case 'stats':
            if (empty($dane)) {
                echo "Tablica jest pusta\n";
                break;
            }
            $suma = 0;
            $min = $dane[0];
            $max = $dane[0];
            foreach ($dane as $v) {
                $suma += $v;
                if ($v < $min) $min = $v;
                if ($v > $max) $max = $v;
            }
            $srednia = $suma / count($dane);
            echo "Suma: $suma | Średnia: $srednia | Min: $min | Max: $max\n";
            break;

        case 'show':
            printArray($dane);
            break;

        case 'reset':
            $dane = [];
            break;

        case 'save':
            echo json_encode(["dane" => $dane]) . "\n";
            break;

        case 'history':
            foreach ($historia as $idx => $wpis) {
                echo ($idx + 1) . ": " . $wpis . "\n";
            }
            break;

        case 'help':
            echo "Dostępne polecenia: push, pop, insert, delete, sort, rsort, filter, unique, reverse, chunk, slice, stats, show, reset, save, history, help, exit\n";
            break;

        case 'exit':
            echo "Do widzenia!\n";
            exit(0);

        default:
            echo "Nieznane polecenie: $polecenie\n";
            $sukces = false;
            break;
    }

    if ($sukces) {
        $historia[] = trim($linia);
        $historia = array_slice($historia, -10);
    }
}
?>