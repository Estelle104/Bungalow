<?php

use Bungalows\Base;

class ReservationModel
{
    public static function toutes(): array
    {
        $pdo = Base::ouvrir();

        $sql = "SELECT * FROM reservation ORDER BY arrivee";

        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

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