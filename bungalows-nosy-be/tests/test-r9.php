<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Bungalows\Models\RemiseModel;

$tests = [
    [0, false, 0],
    [1, false, 0],
    [2, false, 5],
    [4, false, 5],
    [5, false, 8],
    [10, false, 8],
    [5, true, 0],
];

foreach ($tests as [$sejours, $hauteSaison, $attendu]) {
    $resultat = RemiseModel::calculerRemiseFidelite($sejours, $hauteSaison);
    $ok = $resultat === $attendu;

    echo sprintf(
        '%d séjour(s), haute saison %s : %d%% %s%s',
        $sejours,
        $hauteSaison ? 'oui' : 'non',
        $resultat,
        $ok ? '[OK]' : '[ERREUR]',
        PHP_EOL
    );
}
