<?php 


class BungalowController
{
    public static function index(): void
    {
        $bungalows = BungalowModel::tous();

        Flight::json($bungalows);
    }
}