<?php
declare(strict_types=1);

namespace app\services;

use app\models\Reservation;
use Bungalows\Dates;

final class Annulation
{
    private Reservation $reservations;

    public function __construct(Reservation $reservations)
    {
        $this->reservations = $reservations;
    }

    public function annuler(int $id, string $dateAnnulation): array
    {
        if ($id < 1 || Dates::lire($dateAnnulation) === null) {
            return ['erreurs' => ['La réservation ou la date d’annulation est invalide.']];
        }

        $reservation = $this->reservations->trouverParId($id);
        if ($reservation === null) {
            return ['erreurs' => ['Réservation introuvable.']];
        }
        if ($reservation['statut'] !== 'CONFIRMEE') {
            return ['erreurs' => ['Cette réservation est déjà annulée.']];
        }
        if ($dateAnnulation >= $reservation['depart']) {
            return ['erreurs' => ['Le séjour est terminé, il ne peut plus être annulé.']];
        }

        $joursAvantArrivee = Dates::ecartJours($dateAnnulation, $reservation['arrivee']);
        $hauteSaison = Tarification::estHauteSaison($reservation['arrivee']);
        $seuil = $hauteSaison ? 2 : 1;
        if ($joursAvantArrivee >= 14 * $seuil) {
            $pourcentage = 0;
        } elseif ($joursAvantArrivee >= 7 * $seuil) {
            $pourcentage = 30;
        } elseif ($joursAvantArrivee >= 2 * $seuil) {
            $pourcentage = 70;
        } else {
            $pourcentage = 100;
        }

        $penalite = intdiv((int) $reservation['net'] * $pourcentage + 50, 100);
        $remboursement = max(0, (int) $reservation['verse'] - $penalite);
        $resteDu = max(0, $penalite - (int) $reservation['verse']);
        $this->reservations->annuler($id, $penalite, $remboursement, $dateAnnulation);

        return [
            'erreurs' => [],
            'penalite' => $penalite,
            'remboursement' => $remboursement,
            'reste_du' => $resteDu,
        ];
    }
}
