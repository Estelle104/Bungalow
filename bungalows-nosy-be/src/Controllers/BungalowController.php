<?php
declare(strict_types=1);

namespace Bungalows\Controllers;

use Bungalows\Models\BungalowModel;

class BungalowController
{
    public static function index(): void
    {
        $bungalows = BungalowModel::tous();

        \Flight::json($bungalows);
    }
}