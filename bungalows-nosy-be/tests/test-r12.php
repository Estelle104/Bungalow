<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Bungalows\Models\TarifModel;

$tests = [
    [612000, '2026-12-25', '2026-12-18', 184000],
    [612000, '2026-12-24', '2026-12-18', 612000],
    [2340000, '2026-12-24', '2026-12-18', 2340000],
    [1000001, '2026-12-25', '2026-12-18', 301000],
];

foreach ($tests as [$net, $arrivee, $jour, $attendu]) {
    $resultat = TarifModel::calculerAcompte($net, $arrivee, $jour);
    $ok = $resultat === $attendu;

    echo sprintf(
        'Net %d Ar, arrivée %s : acompte %d Ar %s%s',
        $net,
        $arrivee,
        $resultat,
        $ok ? '[OK]' : '[ERREUR]',
        PHP_EOL
    );
}
