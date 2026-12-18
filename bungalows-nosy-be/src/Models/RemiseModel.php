<?php
declare(strict_types=1);

namespace Bungalows\Models;
use Bungalows\Base;
use PDO;


class RemiseModel
{
    // R8 : remise longue durée
    public static function calculerRemiseLongueDuree(
        int $nombreNuits
    ): int {
        if ($nombreNuits >= 14) {
            return 15;
        }

        if ($nombreNuits >= 7) {
            return 10;
        }

        return 0;
    }

    /*
    * R9 : compter les séjours terminés d'un client.
    */
    public static function compterSejoursTermines(
        string $email,
        string $jour
    ): int {
        $pdo = Base::ouvrir();

        $sql = "
            SELECT COUNT(*)
            FROM reservation
            WHERE LOWER(TRIM(email)) = LOWER(TRIM(:email))
              AND statut = 'CONFIRMEE'
              AND depart <= :jour
        ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'email' => $email,
            'jour' => $jour
        ]);

        return (int) $stmt->fetchColumn();
    }
    /*
    * R9 : calcul de la remise fidélité.
    */
    public static function calculerRemiseFidelite(
        int $nombreSejoursTermines,
        bool $contientHauteSaison
    ): int {
        // Pas de remise fidélité en haute saison.
        if ($contientHauteSaison) {
            return 0;
        }
    
        if ($nombreSejoursTermines >= 5) {
            return 8;
        }
    
        if ($nombreSejoursTermines >= 2) {
            return 5;
        }
    
        return 0;
    }

    // R10 : les remises ne sont pas cumulables.
    // En cas d'égalité, la remise longue durée est retenue.
    public static function choisirRemise(
        int $remiseLongueDuree,
        int $remiseFidelite
    ): int {
        return $remiseLongueDuree >= $remiseFidelite
            ? $remiseLongueDuree
            : $remiseFidelite;
    }
}
