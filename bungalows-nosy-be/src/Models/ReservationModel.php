<?php
declare(strict_types=1);

namespace Bungalows\Models;

use Bungalows\Base;
use Bungalows\Dates;
use DateTimeImmutable;
use PDO;

class ReservationModel
{
    /*
     * Récupérer toutes les réservations.
     */
    public static function toutes(): array
    {
        $pdo = Base::ouvrir();

        $sql = "SELECT * FROM reservation ORDER BY arrivee";

        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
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

    public static function compterConflits(int $idBungalow,string $arrivee,string $depart,?int $idReservationIgnoree = null): int {
        $pdo = Base::ouvrir();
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
}