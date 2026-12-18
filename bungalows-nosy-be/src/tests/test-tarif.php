<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Dates;
use Bungalows\Models\TarifModel;

function verifie(string $nom, int $obtenu, int $attendu): void
{
    echo ($obtenu === $attendu ? 'OK     ' : 'ERREUR ') . "$nom : $obtenu (attendu $attendu)\n";
}

// Prix d'une nuit (Vanille, 180 000 Ar)
verifie('jeudi 4 fév 2027',    TarifModel::prixNuit(180000, '2027-02-04'), 180000);
verifie('vendredi 5 fév 2027', TarifModel::prixNuit(180000, '2027-02-05'), 216000);
verifie('vendredi 16 juil 2027', TarifModel::prixNuit(180000, '2027-07-16'), 324000);

// Sous-totaux des exemples A, B, D, E, F, G, H
$st = fn(int $base, string $a, string $d) => TarifModel::sousTotal($base, Dates::nuits($a, $d));
verifie('A', $st(180000, '2027-02-04', '2027-02-07'), 612000);
verifie('B', $st(180000, '2027-02-08', '2027-02-15'), 1332000);
verifie('D', $st(180000, '2027-02-08', '2027-02-13'), 936000);
verifie('E', $st(180000, '2027-07-13', '2027-07-18'), 1350000);
verifie('F', $st(250000, '2027-03-01', '2027-03-15'), 3700000);
verifie('G', $st(250000, '2027-03-01', '2027-03-11'), 2600000);
verifie('H', $st(180000, '2027-12-28', '2028-01-03'), 1728000);

// Séjour minimal
$min = fn(string $a, string $d) => TarifModel::sejourMinimal(Dates::nuits($a, $d));
verifie('24 → 27 déc (5 mini)',  $min('2027-12-24', '2027-12-27'), 5);
verifie('14 → 16 juil (3 mini)', $min('2027-07-14', '2027-07-16'), 3);
verifie('20 → 23 déc (accepté)', $min('2027-12-20', '2027-12-23'), 1);