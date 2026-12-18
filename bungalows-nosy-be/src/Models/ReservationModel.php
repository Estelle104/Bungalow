<?php

declare(strict_types=1);

namespace Bungalows\Models;

use Bungalows\Dates;
use Bungalows\Base;
use PDO;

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

    /*
     * Rechercher une réservation par son identifiant.
     */
    public static function trouver(int $id): ?array
    {
        $pdo = Base::ouvrir();

        $sql = "SELECT * FROM reservation WHERE id = :id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        $reservation = $stmt->fetch(PDO::FETCH_ASSOC);

        return $reservation ?: null;
    }

    // R2 : compter le nombre de conflits pour un bungalow sur une période donnée.
    public static function compterConflits(
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $idReservationIgnoree = null,
        ?PDO $connexion = null
    ): int {
        $pdo = $connexion ?? Base::ouvrir();
        $sql = "
            SELECT COUNT(*)
            FROM (
                SELECT r.id
                FROM reservation r
                WHERE r.id_bungalow = :id_bungalow_res
                    AND r.statut = 'CONFIRMEE'
                    AND r.arrivee < :depart_res
                    AND r.depart > :arrivee_res
                    AND (
                        :ignorer_res IS NULL
                        OR r.id <> :ignorer_res_id
                    )

                UNION ALL

                SELECT f.id
                FROM fermeture f
                WHERE f.id_bungalow = :id_bungalow_ferm
                    AND f.debut < :depart_ferm
                    AND f.fin > :arrivee_ferm
            ) AS conflits
        ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'id_bungalow_res' => $idBungalow,
            'depart_res' => $depart,
            'arrivee_res' => $arrivee,
            'ignorer_res' => $idReservationIgnoree,
            'ignorer_res_id' => $idReservationIgnoree,
            'id_bungalow_ferm' => $idBungalow,
            'depart_ferm' => $depart,
            'arrivee_ferm' => $arrivee
        ]);

        return (int) $stmt->fetchColumn();
    }

    /** R15 : enregistre une réservation avec la connexion transactionnelle. */
    public static function creer(PDO $pdo, array $demande, int $net, int $taxe, int $acompte): void
    {
        $sql = 'INSERT INTO reservation
            (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
             net, taxe, verse, cree_le)
            VALUES (:id_bungalow, :nom_client, :email, :arrivee, :depart, :adultes,
                    :enfants, :net, :taxe, :verse, :cree_le)';

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'id_bungalow' => $demande['id_bungalow'],
            'nom_client' => $demande['nom_client'],
            'email' => $demande['email'],
            'arrivee' => $demande['arrivee'],
            'depart' => $demande['depart'],
            'adultes' => $demande['adultes'],
            'enfants' => $demande['enfants'],
            'net' => $net,
            'taxe' => $taxe,
            'verse' => $acompte,
            'cree_le' => date('Y-m-d H:i:s'),
        ]);
    }

    /** Récupère les réservations destinées à l'affichage. */
    public static function toutesAvecBungalow(): array
    {
        $pdo = Base::ouvrir();
        return $pdo->query(
            'SELECT r.*, b.nom AS bungalow
             FROM reservation r
             JOIN bungalow b ON b.id = r.id_bungalow
             ORDER BY r.arrivee, r.id'
        )->fetchAll();
    }

    /** R15 : vérifie et enregistre une réservation dans une transaction SQLite. */
    public static function reserver(
        array $demande,
        int $net,
        int $taxe,
        int $acompte
    ): void {
        $pdo = Base::ouvrir();

        try {
            $pdo->exec('BEGIN IMMEDIATE');

            if (self::compterConflits(
                $demande['id_bungalow'],
                $demande['arrivee'],
                $demande['depart'],
                null,
                $pdo
            ) > 0) {
                throw new \RuntimeException('Le bungalow est déjà occupé sur cette période.');
            }

            self::creer($pdo, $demande, $net, $taxe, $acompte);
            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    /*
    * Refus d'annulation : réservation inconnue, déjà annulée, ou séjour terminé.
    * Retourne un texte de refus, ou null si l'annulation est possible.
    */
    public static function refusAnnulation(?array $reservation, string $jour): ?string
    {
        if ($reservation === null) {
            return "Réservation inconnue.";
        }
        if ($reservation['statut'] === 'ANNULEE') {
            return "Cette réservation est déjà annulée.";
        }
        if (Dates::lire($jour) === null) {
            return "La date d'annulation est invalide.";
        }
        if ($jour >= $reservation['depart']) {
            return "Annulation impossible : le séjour est terminé.";
        }
        return null;
    }


    public static function annuler(int $id, string $dateAnnulation, int $penalite, int $remboursement): bool
    {
        $pdo = Base::ouvrir();

        $stmt = $pdo->prepare("
        UPDATE reservation
        SET statut = 'ANNULEE',
            penalite = :penalite,
            remboursement = :remboursement,
            annulee_le = :annulee_le
        WHERE id = :id
          AND statut = 'CONFIRMEE'
    ");

        $stmt->execute([
            'penalite' => $penalite,
            'remboursement' => $remboursement,
            'annulee_le' => $dateAnnulation,
            'id' => $id,
        ]);

        return $stmt->rowCount() === 1;
    }
}
