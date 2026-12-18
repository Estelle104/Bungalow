
<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Bungalows\Controllers\BungalowController;

function testerDisponibilite(
    string $nom,
    int $idBungalow,
    string $arrivee,
    string $depart,
    bool $attendu,
    ?int $idReservationIgnoree = null
): void {
    $resultat = BungalowController::voirDisponibilite(
        $idBungalow,
        $arrivee,
        $depart,
        $idReservationIgnoree
    );

    $reussi = $resultat['disponible'] === $attendu;

    echo ($reussi ? '[OK] ' : '[ECHEC] ') . $nom . PHP_EOL;

    if (!$reussi) {
        echo '  Attendu : ' . ($attendu ? 'true' : 'false') . PHP_EOL;
        echo '  Obtenu : ' . var_export($resultat['disponible'], true) . PHP_EOL;
        echo '  Message : ' . $resultat['message'] . PHP_EOL;
    }
}

// 1. Période libre
testerDisponibilite(
    'Période libre',
    1, '2027-02-10', '2027-02-13', true
);

// 2. Réservation occupée
testerDisponibilite(
    'Réservation entièrement occupée',
    1, '2027-01-14', '2027-01-16', false
);

// 3. Chevauchement partiel
testerDisponibilite(
    'Chevauchement partiel',
    1, '2027-01-13', '2027-01-15', false
);

// 4. Deux réservations en conflit
testerDisponibilite(
    'Deux réservations en conflit',
    1, '2027-01-12', '2027-01-16', false
);

// 5. Arrivée le jour du départ de Rasoa
testerDisponibilite(
    'Arrivée le jour du départ',
    1, '2027-01-16', '2027-01-18', true
);

// 6. Réservation annulée uniquement
testerDisponibilite(
    'Réservation annulée non bloquante',
    1, '2027-02-10', '2027-02-13', true
);

// 7. Fermeture
testerDisponibilite(
    'Période pendant une fermeture',
    2, '2027-03-02', '2027-03-04', false
);

// 8. Départ le jour de fermeture
testerDisponibilite(
    'Départ le jour de fermeture',
    2, '2027-02-27', '2027-03-01', true
);

// 9. Arrivée le jour de réouverture
testerDisponibilite(
    'Arrivée le jour de réouverture',
    2, '2027-03-08', '2027-03-10', true
);

// 10. Bungalow inexistant
testerDisponibilite(
    'Bungalow inexistant',
    999, '2027-02-10', '2027-02-13', false
);

// 11. Ignorer Rakoto (ID 3)
testerDisponibilite(
    'Ignorer la réservation ID 3',
    1, '2027-01-12', '2027-01-14', true, 3
);

// 12. Ignorer Rakoto mais conserver le conflit avec Rasoa
testerDisponibilite(
    'Autre réservation toujours bloquante',
    1, '2027-01-12', '2027-01-15', false, 3
);

// 13. Une fermeture reste bloquante
testerDisponibilite(
    'Fermeture toujours bloquante',
    2, '2027-03-02', '2027-03-04', false, 3
);
