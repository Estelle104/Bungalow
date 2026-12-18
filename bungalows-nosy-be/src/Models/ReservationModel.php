<?php
declare(strict_types=1);

namespace Bungalows\Models;

use Bungalows\Dates;

class ReservationModel
{
    /*
     * R1, R3 et R4 : validation d'une demande.
     */
    public static function validerDemande(
        array $demande,
        ?array $bungalow,
        string $jour
    ): array {
        $arrivee = Dates::lire($demande['arrivee'] ?? '');
        $depart = Dates::lire($demande['depart'] ?? '');
        $dateJour = Dates::lire($jour);

        // Si une date est invalide, on affiche uniquement ce refus.
        if ($arrivee === null || $depart === null) {
            return ["Les dates saisies sont invalides."];
        }

        if ($dateJour === null) {
            return ["La date du jour est invalide."];
        }

        $erreurs = [];

        // R1 : l'arrivée ne doit pas être dans le passé.
        if ($arrivee < $dateJour) {
            $erreurs[] = "La date d'arrivée ne peut pas être dans le passé.";
        }

        // R1 : le départ doit être strictement après l'arrivée.
        if ($depart <= $arrivee) {
            $erreurs[] = "La date de départ doit être après la date d'arrivée.";
        } else {
            // R4 : maximum 30 nuits.
            $nuits = Dates::ecartJours($demande['arrivee'], $demande['depart']);

            if ($nuits > 30) {
                $erreurs[] = "Un séjour ne peut pas dépasser 30 nuits.";
            }
        }

        // Un bungalow inexistant est refusé.
        if ($bungalow === null) {
            $erreurs[] = "Le bungalow demandé n'existe pas.";
        }

        $adultes = (int) ($demande['adultes'] ?? 0);
        $enfants = (int) ($demande['enfants'] ?? 0);

        // R4 : au moins un adulte.
        if ($adultes < 1) {
            $erreurs[] = "Il faut au moins un adulte.";
        }

        if ($enfants < 0) {
            $erreurs[] = "Le nombre d'enfants ne peut pas être négatif.";
        }

        // R3 : deux enfants occupent une place.
        if ($bungalow !== null && $enfants >= 0) {
            $placesNecessaires = $adultes + intdiv($enfants + 1, 2);

            if ($placesNecessaires > (int) $bungalow['capacite']) {
                $erreurs[] = "La capacité du bungalow est insuffisante.";
            }
        }

        return $erreurs;
    }
}
