<?php
declare(strict_types=1);

namespace app\controllers;

use app\models\Bungalow;
use app\models\Fermeture;
use app\models\Reservation;
use app\models\ReservationDisponibilite;
use app\services\Disponibilite;
use app\services\ProchaineArriveeLibre;
use Bungalows\Base;
use InvalidArgumentException;
use flight\Engine;

final class RechercheArriveeLibreController
{
    private Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public function rechercher(): void
    {
        $db = Base::ouvrir();
        $bungalows = new Bungalow($db);
        $idBungalow = filter_var($_POST['id_bungalow'] ?? null, FILTER_VALIDATE_INT);
        $nombreNuits = filter_var($_POST['nombre_nuits'] ?? null, FILTER_VALIDATE_INT);
        $dateDebut = self::textePost('date_debut');
        $recherche = [
            'id_bungalow' => is_int($idBungalow) ? $idBungalow : 0,
            'nombre_nuits' => is_int($nombreNuits) ? $nombreNuits : 0,
            'date_debut' => $dateDebut,
            'date' => null,
            'erreur' => null,
        ];

        try {
            if (!is_int($idBungalow) || !is_int($nombreNuits)) {
                throw new InvalidArgumentException('Le bungalow et le nombre de nuits doivent être des entiers.');
            }

            $disponibilite = new Disponibilite(
                new ReservationDisponibilite($db),
                new Fermeture($db)
            );
            $recherche['date'] = (new ProchaineArriveeLibre($disponibilite, $bungalows))->trouver(
                $idBungalow,
                $nombreNuits,
                $dateDebut
            );
        } catch (InvalidArgumentException $exception) {
            $recherche['erreur'] = $exception->getMessage();
        }

        $this->app->render('accueil', [
            'bungalows' => $bungalows->listerTous(),
            'reservations' => (new Reservation($db))->listerAvecBungalow(),
            'jour' => date('Y-m-d'),
            'saisie' => [],
            'resultat' => null,
            'message' => null,
            'rechercheLibre' => $recherche,
        ]);
    }

    private static function textePost(string $nom): string
    {
        $valeur = $_POST[$nom] ?? '';

        return is_string($valeur) ? trim($valeur) : '';
    }
}
