<?php
declare(strict_types=1);

namespace Bungalows\Models;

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

    // R9 : remise fidélité

    // R10 : choix de la meilleure remise
}