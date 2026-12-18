<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Bungalows\Models\RemiseModel;

$tests = [
    [0, 0, 0],
    [10, 8, 10],
    [5, 8, 8],
    [10, 10, 10],
    [15, 8, 15],
];

foreach ($tests as [$remiseLongueDuree, $remiseFidelite, $attendu]) {
    $resultat = RemiseModel::choisirRemise($remiseLongueDuree, $remiseFidelite);
    $ok = $resultat === $attendu;

    echo sprintf(
        'Longue durée %d%%, fidélité %d%% : %d%% %s%s',
        $remiseLongueDuree,
        $remiseFidelite,
        $resultat,
        $ok ? '[OK]' : '[ERREUR]',
        PHP_EOL
    );
}
