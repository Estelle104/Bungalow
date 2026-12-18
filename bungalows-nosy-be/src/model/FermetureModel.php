<?php
declare(strict_types=1);

namespace Bungalows\Models;

use Bungalows\Base;
use PDO;

class FermetureModel
{
    public static function toutes(): array
    {
        $pdo = Base::ouvrir();

        $sql = "SELECT * FROM fermeture ORDER BY debut";

        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function parBungalow(int $idBungalow): array
    {
        $pdo = Base::ouvrir();

        $sql = "SELECT * FROM fermeture
                WHERE id_bungalow = :id
                ORDER BY debut";

        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $idBungalow]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}