<?php
declare(strict_types=1);

namespace app\controllers;

use app\models\Bungalow;
use app\models\Reservation;
use app\services\Annulation;
use Bungalows\Base;
use flight\Engine;

final class AnnulationController
{
    private Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public function annuler(string $id): void
    {
        $db = Base::ouvrir();
        $date = (string) ($_POST['jour'] ?? date('Y-m-d'));
        $resultat = (new Annulation(new Reservation($db)))->annuler((int) $id, $date);
        if ($resultat['erreurs'] === []) {
            $resultat['texte'] = 'Réservation annulée. Pénalité : '
                . number_format($resultat['penalite'], 0, ',', ' ') . ' Ar, remboursement : '
                . number_format($resultat['remboursement'], 0, ',', ' ') . ' Ar, reste dû : '
                . number_format($resultat['reste_du'], 0, ',', ' ') . ' Ar.';
        }

        $this->app->render('accueil', [
            'bungalows' => (new Bungalow($db))->listerTous(),
            'reservations' => (new Reservation($db))->listerAvecBungalow(),
            'jour' => $date,
            'saisie' => [],
            'message' => [
                'type' => $resultat['erreurs'] === [] ? 'ok' : 'erreur',
                'texte' => $resultat['texte'] ?? implode(' ', $resultat['erreurs']),
            ],
            'resultat' => null,
        ]);
    }
}
