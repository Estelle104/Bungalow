<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Bungalows\Models\TarifModel;

$tests = [
    [2, 3, 12000],
    [2, 7, 28000],
    [2, 10, 28000],
    [3, 10, 42000],
    [0, 10, 0],
];

foreach ($tests as [$adultes, $nuits, $attendu]) {
    $resultat = TarifModel::calculerTaxeSejour($adultes, $nuits);
    $ok = $resultat === $attendu;

    echo sprintf(
        '%d adulte(s), %d nuit(s) : %d Ar %s%s',
        $adultes,
        $nuits,
        $resultat,
        $ok ? '[OK]' : '[ERREUR]',
        PHP_EOL
    );
}
