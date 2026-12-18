<?php

declare(strict_types=1);

namespace Bungalows\Controllers;

use Bungalows\Base;
use Bungalows\Models\BungalowModel;
use Bungalows\Models\ReservationModel;
use Bungalows\Dates;
use Bungalows\Models\TarifModel;

class DemandeController
{
    /**
     * Récupère les données envoyées par le formulaire.
     */
    private static function demande(): array
    {
        $d = \Flight::request()->data;

        return [
            'id_bungalow' => (int) $d->id_bungalow,
            'nom_client'  => trim((string) $d->nom_client),
            'email'       => trim((string) $d->email),
            'arrivee'     => (string) $d->arrivee,
            'depart'      => (string) $d->depart,
            'adultes'     => (int) $d->adultes,
            'enfants'     => (int) $d->enfants,
        ];
    }

    /**
     * Récupère la date de simulation.
     */
    private static function jour(): string
    {
        $d = \Flight::request()->data;
        $jour = (string) ($d->jour ?: \Flight::request()->query->jour);

        return $jour !== '' ? $jour : date('Y-m-d');
    }

    /**
     * Affiche la page avec les données nécessaires.
     */
    private static function afficher(array $extra = []): void
    {
        $db = Base::ouvrir();

        \Flight::render('accueil', $extra + [
            'bungalows' => BungalowModel::tous(),
            'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
            'jour' => self::jour(),
            'saisie' => [],
            'resultat' => null,
            'message' => null,
        ]);
    }

    /**
     * Calcule un devis sans enregistrer de réservation.
     */
    public static function devis(): void
    {
        $demande = self::demande();
        $jour = self::jour();

        $bungalow = BungalowModel::trouver($demande['id_bungalow']);

        $erreurs = ReservationModel::validerDemande($demande, $bungalow, $jour);

        $nuits = [];

        // R7 et R2 : contrôlés seulement si la demande est valide, mais ensemble
        if (empty($erreurs)) {
            $nuits = Dates::nuits($demande['arrivee'], $demande['depart']);

            $refus = TarifModel::refusSejourMinimal($nuits);
            if ($refus !== null) {
                $erreurs[] = $refus;
            }

            $disponibilite = BungalowController::voirDisponibilite(
                $demande['id_bungalow'],
                $demande['arrivee'],
                $demande['depart']
            );
            if (!$disponibilite['disponible']) {
                $erreurs[] = $disponibilite['message'];
            }
        }

        if (!empty($erreurs)) {
            self::afficher([
                'saisie' => $demande,
                'resultat' => ['erreurs' => $erreurs],
            ]);
            return;
        }

        // Devis partiel : la personne B ajoutera remise, taxe, total et acompte.
        $prixBase = (int) $bungalow['prix_base'];
        $sousTotal = TarifModel::sousTotal($prixBase, $nuits);

        self::afficher([
            'saisie' => $demande,
            'resultat' => [
                'erreurs' => [],
                'lignes' => [
                    ['Nombre de nuits', (string) count($nuits)],
                    ['Sous-total', number_format($sousTotal, 0, ',', ' ') . ' Ar'],
                ],
                'detail' => TarifModel::detailNuits($prixBase, $nuits),
                'reservable' => true,
            ],
        ]);
    }
}
