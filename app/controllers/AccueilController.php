<?php
declare(strict_types=1);

namespace app\controllers;

use app\models\Bungalow;
use app\models\Reservation;
use Bungalows\Base;
use flight\Engine;

final class AccueilController
{
    private Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public function index(): void
    {
        $db = Base::ouvrir();
        $this->app->render('accueil', [
            'bungalows' => (new Bungalow($db))->listerTous(),
            'reservations' => (new Reservation($db))->listerAvecBungalow(),
            'jour' => date('Y-m-d'),
            'saisie' => [],
            'resultat' => null,
            'message' => null,
        ]);
    }
}
