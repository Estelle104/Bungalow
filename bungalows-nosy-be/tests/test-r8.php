<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Bungalows\Models\RemiseModel;

$tests = [
    1 => 0,
    6 => 0,
    7 => 10,
    10 => 10,
    13 => 10,
    14 => 15,
    20 => 15
];

foreach ($tests as $nuits => $attendu) {
    $resultat = RemiseModel::calculerRemiseLongueDuree($nuits);

    echo $nuits . " nuits : "
        . $resultat . "%";

    echo $resultat === $attendu ? " [OK]\n" : " [ERREUR]\n";
}