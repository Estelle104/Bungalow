<?php
declare(strict_types=1);

namespace Bungalows\Controllers;

use Bungalows\Models\BungalowModel;
use Bungalows\Models\ReservationModel;

class BungalowController
{
    public static function index(): void
    {
        $bungalows = BungalowModel::tous();

        \Flight::json($bungalows);
    }

    // Vérifie la disponibilité d'un bungalow pour une période donnée.
    public static function voirDisponibilite(int $idBungalow,string $arrivee,string $depart,?int $idReservationIgnoree = null): array {
        $bungalow = BungalowModel::trouver($idBungalow);
        if (!$bungalow) {
            return [
                'disponible' => false,
                'message' => 'Bungalow inexistant.'
            ];
        }
        $conflit = ReservationModel::compterConflits($idBungalow,$arrivee,$depart,$idReservationIgnoree);
    
        return [
            'disponible' => !$conflit,
            'message' => $conflit
                ? 'Le bungalow est déjà occupé sur cette période.'
                : 'Le bungalow est disponible.'
        ];
    }
}