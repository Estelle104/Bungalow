<?php
declare(strict_types=1);

namespace Bungalows\Models;

use Bungalows\Base;
use PDO;

class BungalowModel
{
    public static function tous(): array
    {
        $pdo = Base::ouvrir();

        $sql = "SELECT * FROM bungalow ORDER BY id";

        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function trouver(int $id): ?array
    {
        $pdo = Base::ouvrir();

        $sql = "SELECT * FROM bungalow WHERE id = :id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        $bungalow = $stmt->fetch(PDO::FETCH_ASSOC);

        return $bungalow ?: null;
    }
}