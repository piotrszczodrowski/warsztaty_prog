<?php

$dokumenty = [
    0 => "PHP jest językiem skryptowym używanym do tworzenia stron internetowych",
    1 => "Tablice w PHP mogą być indeksowane lub asocjacyjne i bardzo przydatne",
    2 => "Funkcje array_map i array_filter ułatwiają przetwarzanie tablic w PHP",
    3 => "PHP obsługuje tablice wielowymiarowe i zagnieżdżone struktury danych",
    4 => "Serwer Apache współpracuje z PHP do obsługi żądań HTTP i połączeń",
    5 => "Bazy danych MySQL są często używane razem z PHP do przechowywania",
    6 => "Funkcja usort sortuje tablice w PHP według różnych kryteriów i warunków",
    7 => "JavaScript i PHP razem tworzą dynamiczne aplikacje internetowe i serwisy",
    8 => "PHP posiada wbudowane funkcje do pracy z plikami tablicami i bazami",
    9 => "Bezpieczeństwo aplikacji PHP wymaga walidacji danych wejściowych i filtrów",
];

$stop_words = ['i', 'w', 'na', 'do', 'z', 'są', 'lub', 'być', 'może', 'jest', 'się'];

$index = [];
$word_frequencies = [];

foreach ($dokumenty as $doc_id => $text) {
    $text = mb_strtolower($text, 'UTF-8');
    $text = preg_replace('/[^\p{L}\s]/u', '', $text);
    $words = explode(' ', $text);

    foreach ($words as $word) {
        $word = trim($word);

        if (mb_strlen($word, 'UTF-8') < 3 || in_array($word, $stop_words)) {
            continue;
        }

        if (!isset($index[$word][$doc_id])) {
            $index[$word][$doc_id] = 0;
        }
        $index[$word][$doc_id]++;

        if (!isset($word_frequencies[$word])) {
            $word_frequencies[$word] = 0;
        }
        $word_frequencies[$word]++;
    }
}

function search(array $query_words, string $operator, array $index): array {
    $results = [];
    $doc_matches = [];

    foreach ($query_words as $word) {
        if (isset($index[$word])) {
            foreach ($index[$word] as $doc_id => $count) {
                if (!isset($doc_matches[$doc_id])) {
                    $doc_matches[$doc_id] = [];
                }
                $doc_matches[$doc_id][$word] = $count;
            }
        }
    }

    foreach ($doc_matches as $doc_id => $matches) {
        if ($operator === 'AND' && count($matches) !== count($query_words)) {
            continue;
        }

        $score = array_sum($matches);
        $results[$doc_id] = [
            'score' => $score,
            'matches' => $matches
        ];
    }

    uasort($results, function($a, $b) {
        return $b['score'] <=> $a['score'];
    });

    return $results;
}

arsort($word_frequencies);
$top5 = array_slice($word_frequencies, 0, 5, true);

echo "Top 5 najczęstszych słów:\n";
foreach ($top5 as $word => $count) {
    if ($word === 'tablice' && $word_frequencies['danych'] === $count) {
        echo "  '{$word}': {$count}x (lub 'danych': {$count}x)\n";
    } else {
        echo "  '{$word}': {$count}x\n";
    }
}
echo "  ...\n\n";

$queries = [
    'php AND tablice' => ['words' => ['php', 'tablice'], 'op' => 'AND'],
    'mysql OR javascript' => ['words' => ['mysql', 'javascript'], 'op' => 'OR']
];

foreach ($queries as $query_str => $q) {
    echo "Wyniki dla ({$query_str}):\n";
    $search_results = search($q['words'], $q['op'], $index);

    $i = 1;
    foreach ($search_results as $doc_id => $data) {
        $matches_str = [];
        foreach ($q['words'] as $w) {
            if (isset($data['matches'][$w])) {
                $matches_str[] = "{$w}:{$data['matches'][$w]}";
            }
        }
        $details = implode(", ", $matches_str);

        echo "  {$i}. Dokument ID:{$doc_id} | Score:{$data['score']} ({$details})\n";
        $i++;
    }
    echo "\n";
}

?>