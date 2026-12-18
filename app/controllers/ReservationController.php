<?php
declare(strict_types=1);

namespace app\controllers;

use app\models\Bungalow;
use app\models\Reservation;
use app\services\ReservationSecurisee;
use Bungalows\Base;
use flight\Engine;

final class ReservationController
{
    private Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public function reserver(): void
    {
        $db = Base::ouvrir();
        $bungalows = new Bungalow($db);
        $jour = self::textePost('jour');
        if ($jour === '') {
            $jour = date('Y-m-d');
        }

        $idBungalow = filter_var(self::textePost('id_bungalow'), FILTER_VALIDATE_INT);
        $adultes = filter_var(self::textePost('adultes'), FILTER_VALIDATE_INT);
        $enfants = filter_var(self::textePost('enfants'), FILTER_VALIDATE_INT);
        $saisie = [
            'id_bungalow' => is_int($idBungalow) ? $idBungalow : 0,
            'nom_client' => self::textePost('nom_client'),
            'email' => self::textePost('email'),
            'arrivee' => self::textePost('arrivee'),
            'depart' => self::textePost('depart'),
            'adultes' => self::textePost('adultes'),
            'enfants' => self::textePost('enfants'),
        ];

        if (!is_int($idBungalow) || !is_int($adultes) || !is_int($enfants)) {
            $resultat = [
                'succes' => false,
                'erreurs' => ['Le bungalow, le nombre d’adultes et le nombre d’enfants doivent être des entiers.'],
            ];
        } else {
            $resultat = (new ReservationSecurisee($db))->reserver(
                $idBungalow,
                $saisie['nom_client'],
                $saisie['email'],
                $saisie['arrivee'],
                $saisie['depart'],
                $adultes,
                $enfants,
                $jour
            );
        }

        if ($resultat['succes']) {
            $acompte = number_format($resultat['devis']['acompte'], 0, ',', ' ');
            $message = [
                'type' => 'ok',
                'texte' => "Réservation confirmée (n° {$resultat['id']}). Acompte à verser : $acompte Ar.",
            ];
            $erreurs = [];
            $vueResultat = null;
        } else {
            $message = ['type' => 'erreur', 'texte' => 'La réservation a été refusée.'];
            $erreurs = $resultat['erreurs'];
            $vueResultat = [
                'erreurs' => $erreurs,
                'lignes' => [],
                'detail' => [],
                'reservable' => false,
            ];
        }

        $this->app->render('accueil', [
            'bungalows' => $bungalows->listerTous(),
            'reservations' => (new Reservation($db))->listerAvecBungalow(),
            'jour' => $jour,
            'saisie' => $saisie,
            'message' => $message,
            'resultat' => $vueResultat,
        ]);
    }

    private static function textePost(string $nom): string
    {
        $valeur = $_POST[$nom] ?? '';

        return is_string($valeur) ? trim($valeur) : '';
    }
}
