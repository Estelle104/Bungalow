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

    
    



}