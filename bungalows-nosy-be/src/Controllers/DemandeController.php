<?php

declare(strict_types=1);

namespace Bungalows\Controllers;

use Bungalows\Models\BungalowModel;
use Bungalows\Models\ReservationModel;
use Bungalows\Models\RemiseModel;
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
        \Flight::render('accueil', $extra + [
            'bungalows' => BungalowModel::tous(),
            'reservations' => ReservationModel::toutesAvecBungalow(),
            'jour' => self::jour(),
            'saisie' => [],
            'resultat' => null,
            'message' => null,
        ]);
    }

    /** Calcule la meilleure remise R8, R9 et R10 pour un séjour. */
    private static function calculerRemise(
        array $demande,
        array $nuits,
        int $sousTotal,
        string $jour
    ): array {
        $remiseLongueDuree = RemiseModel::calculerRemiseLongueDuree(count($nuits));

        $sejoursTermines = RemiseModel::compterSejoursTermines(
            $demande['email'],
            $jour
        );
        $remiseFidelite = RemiseModel::calculerRemiseFidelite(
            $sejoursTermines,
            TarifModel::aUneNuitHauteSaison($nuits)
        );

        $pourcentage = RemiseModel::choisirRemise(
            $remiseLongueDuree,
            $remiseFidelite
        );
        $type = $pourcentage === 0
            ? 'aucune'
            : ($remiseLongueDuree >= $remiseFidelite ? 'longue durée' : 'fidélité');

        return [
            'type' => $type,
            'pourcentage' => $pourcentage,
            'montant' => intdiv($sousTotal * $pourcentage, 100),
        ];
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

        $prixBase = (int) $bungalow['prix_base'];
        $sousTotal = TarifModel::sousTotal($prixBase, $nuits);

        $remise = self::calculerRemise($demande, $nuits, $sousTotal, $jour);
        $montantRemise = $remise['montant'];
        $net = $sousTotal - $montantRemise;

        // R11 : taxe sur les 7 premières nuits, pour les adultes uniquement.
        $taxe = TarifModel::calculerTaxeSejour($demande['adultes'], count($nuits));
        $total = $net + $taxe;

        // R12 : acompte de 30 %, ou totalité du net si l'arrivée est proche.
        $acompte = TarifModel::calculerAcompte($net, $demande['arrivee'], $jour);

        self::afficher([
            'saisie' => $demande,
            'resultat' => [
                'erreurs' => [],
                'lignes' => [
                    ['Nombre de nuits', (string) count($nuits)],
                    ['Sous-total', number_format($sousTotal, 0, ',', ' ') . ' Ar'],
                    ['Remise', $remise['type'] . ' (' . $remise['pourcentage'] . '%) : ' . number_format($montantRemise, 0, ',', ' ') . ' Ar'],
                    ['Net', number_format($net, 0, ',', ' ') . ' Ar'],
                    ['Taxe de séjour', number_format($taxe, 0, ',', ' ') . ' Ar'],
                    ['Total', number_format($total, 0, ',', ' ') . ' Ar'],
                    ['Acompte', number_format($acompte, 0, ',', ' ') . ' Ar'],
                ],
                'detail' => TarifModel::detailNuits($prixBase, $nuits),
                'reservable' => true,
            ],
        ]);
    }

    /**
     * Annule une réservation (R13, R14) : suppression logique avec pénalité.
     */
    public static function annuler($id): void
    {
        $jour = self::jour();
        $reservation = ReservationModel::trouver((int) $id);

        $refus = ReservationModel::refusAnnulation($reservation, $jour);
        if ($refus !== null) {
            self::afficher(['message' => ['type' => 'erreur', 'texte' => $refus]]);
            return;
        }

        $joursAvant = Dates::ecartJours($jour, $reservation['arrivee']);
        $hauteSaison = TarifModel::estHauteSaison($reservation['arrivee']); // R14 : nuit d'arrivée seulement

        $net = (int) $reservation['net'];
        $verse = (int) $reservation['verse'];

        $pourcentage = TarifModel::pourcentagePenalite($joursAvant, $hauteSaison);
        $penalite = TarifModel::penalite($net, $pourcentage);
        $solde = TarifModel::soldeAnnulation($penalite, $verse);

        $fait = ReservationModel::annuler((int) $id, $jour, $penalite, $solde['remboursement']);
        if (!$fait) {
            self::afficher(['message' => ['type' => 'erreur', 'texte' => 'Annulation impossible.']]);
            return;
        }

        self::afficher([
            'message' => ['type' => 'ok', 'texte' => 'Réservation annulée.'],
            'resultat' => [
                'erreurs' => [],
                'lignes' => [
                    ['Jours avant l\'arrivée', (string) $joursAvant],
                    ['Pénalité (' . $pourcentage . ' % du net)', $penalite],
                    ['Déjà versé', $verse],
                    ['Remboursement', $solde['remboursement']],
                    ['Reste dû', $solde['reste_du']],
                ],
            ],
        ]);
    }
    
    /** R15 : vérifie puis enregistre une réservation dans une transaction verrouillée. */
    public static function reserver(): void
    {
        $demande = self::demande();
        $jour = self::jour();
        try {
            $bungalow = BungalowModel::trouver($demande['id_bungalow']);
            $erreurs = ReservationModel::validerDemande($demande, $bungalow, $jour);

            if (!empty($erreurs)) {
                throw new \RuntimeException(implode(' ', $erreurs));
            }

            $nuits = Dates::nuits($demande['arrivee'], $demande['depart']);
            $refus = TarifModel::refusSejourMinimal($nuits);
            if ($refus !== null) {
                throw new \RuntimeException($refus);
            }

            $sousTotal = TarifModel::sousTotal((int) $bungalow['prix_base'], $nuits);
            $remise = self::calculerRemise($demande, $nuits, $sousTotal, $jour);
            $net = $sousTotal - $remise['montant'];
            $taxe = TarifModel::calculerTaxeSejour($demande['adultes'], count($nuits));
            $acompte = TarifModel::calculerAcompte($net, $demande['arrivee'], $jour);

            ReservationModel::reserver($demande, $net, $taxe, $acompte);
            self::afficher([
                'saisie' => $demande,
                'message' => ['type' => 'ok', 'texte' => 'Réservation enregistrée avec succès.'],
            ]);
        } catch (\Throwable $e) {
            self::afficher([
                'saisie' => $demande,
                'message' => ['type' => 'erreur', 'texte' => $e->getMessage()],
            ]);
        }
    }
}
