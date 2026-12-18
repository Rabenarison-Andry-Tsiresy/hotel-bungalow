<?php
declare(strict_types=1);

namespace app\controllers;

use app\models\Bungalow;
use app\models\Fermeture;
use app\models\Reservation;
use app\models\ReservationDisponibilite;
use app\services\Demande;
use app\services\Disponibilite;
use app\services\Tarification;
use app\services\TarificationAvantages;
use Bungalows\Base;
use flight\Engine;

final class DevisController
{
    private Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public function calculer(): void
    {
        $db = Base::ouvrir();
        $bungalows = new Bungalow($db);
        $jour = (string) ($_POST['jour'] ?? date('Y-m-d'));
        $saisie = [
            'id_bungalow' => filter_var($_POST['id_bungalow'] ?? null, FILTER_VALIDATE_INT) ?: 0,
            'arrivee' => trim((string) ($_POST['arrivee'] ?? '')),
            'depart' => trim((string) ($_POST['depart'] ?? '')),
            'nom_client' => trim((string) ($_POST['nom_client'] ?? '')),
            'email' => trim((string) ($_POST['email'] ?? '')),
            'adultes' => filter_var($_POST['adultes'] ?? null, FILTER_VALIDATE_INT),
            'enfants' => filter_var($_POST['enfants'] ?? null, FILTER_VALIDATE_INT),
        ];
        $demande = new Demande($bungalows);
        $erreurDate = $demande->verifierDates($saisie['arrivee'], $saisie['depart'], $jour);

        if ($erreurDate !== null) {
            $erreurs = [$erreurDate];
        } elseif (!is_int($saisie['adultes']) || !is_int($saisie['enfants'])) {
            $erreurs = ['Les nombres d’adultes et d’enfants doivent être des entiers.'];
        } else {
            $erreurs = $demande->verifier(
                $saisie['arrivee'],
                $saisie['depart'],
                $jour,
                $saisie['adultes'],
                $saisie['enfants'],
                $saisie['id_bungalow']
            );
        }

        $disponibilite = new Disponibilite(
            new ReservationDisponibilite($db),
            new Fermeture($db)
        );
        if ($erreurs === [] && !$disponibilite->estDisponible(
            $saisie['id_bungalow'],
            $saisie['arrivee'],
            $saisie['depart']
        )) {
            $erreurs[] = 'Le bungalow n’est pas disponible pour ces dates.';
        }

        $detail = [];
        if ($erreurs === []) {
            $bungalow = $bungalows->trouverParId($saisie['id_bungalow']);
            $minimum = Tarification::dureeMinimale($saisie['arrivee'], $saisie['depart']);
            $nombreNuits = \Bungalows\Dates::ecartJours($saisie['arrivee'], $saisie['depart']);
            if ($nombreNuits < $minimum) {
                $erreurs[] = "Le séjour doit durer au moins $minimum nuit(s).";
            } else {
                $devis = Tarification::devis(
                    (int) $bungalow['prix_base'],
                    $saisie['arrivee'],
                    $saisie['depart']
                );
                foreach ($devis['detail'] as $nuit) {
                    $detail[] = [
                        $nuit['date'] . ' — ' . ucfirst($nuit['saison']) . ($nuit['weekend'] ? ', week-end' : ''),
                        $nuit['prix'],
                    ];
                }
                $avantages = (new TarificationAvantages(new Reservation($db)))->calculer(
                    $saisie['email'] !== '' ? $saisie['email'] : 'inconnu@exemple.mg',
                    $saisie['arrivee'],
                    $jour,
                    $saisie['adultes'],
                    $devis['nuits'],
                    $devis['sous_total'],
                    $devis['nuits_haute_saison'] > 0
                );
                $devis['detail'] = $detail;
                $devis['avantages'] = $avantages;
            }
        }

        $this->app->render('accueil', [
            'bungalows' => $bungalows->listerTous(),
            'reservations' => (new Reservation($db))->listerAvecBungalow(),
            'jour' => $jour,
            'saisie' => $saisie,
            'message' => null,
            'resultat' => [
                'erreurs' => $erreurs,
                'reservable' => $erreurs === [],
                'lignes' => $erreurs === [] ? [
                    ['Nombre de nuits', $devis['nuits'] . ' nuits'],
                    ['Sous-total', $devis['sous_total']],
                    ['Remise', $devis['avantages']['remise_type'] . ' ' . $devis['avantages']['remise_pourcentage'] . ' %'],
                    ['Montant de la remise', $devis['avantages']['remise_montant']],
                    ['Net', $devis['avantages']['net']],
                    ['Taxe de séjour', $devis['avantages']['taxe']],
                    ['Total', $devis['avantages']['total']],
                    ['Acompte', $devis['avantages']['acompte']],
                ] : [],
                'detail' => $erreurs === [] ? $devis['detail'] : [],
            ],
        ]);
    }
}
