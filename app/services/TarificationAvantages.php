<?php
declare(strict_types=1);

namespace app\services;

use app\models\Reservation;
use Bungalows\Dates;
use InvalidArgumentException;

final class TarificationAvantages
{
    private Reservation $reservations;

    public function __construct(Reservation $reservations)
    {
        $this->reservations = $reservations;
    }

    /**
     * Calcule les remises, la taxe et l'acompte à partir des prix établis par la tarification des nuits.
     *
     * @param int $sousTotal Somme des nuits calculée par la tarification de Personne A.
     * @param bool $contientHauteSaison Indique si son détail comprend une nuit de haute saison.
     * @return array{
     *     nombre_nuits: int,
     *     sous_total: int,
     *     remise_type: string,
     *     remise_pourcentage: int,
     *     remise_montant: int,
     *     net: int,
     *     taxe: int,
     *     total: int,
     *     acompte: int
     * }
     */
    public function calculer(
        string $courriel,
        string $arrivee,
        string $dateJour,
        int $adultes,
        int $nombreNuits,
        int $sousTotal,
        bool $contientHauteSaison
    ): array {
        if (trim($courriel) === '' || $adultes < 1 || $nombreNuits < 1 || $sousTotal < 0) {
            throw new InvalidArgumentException('Le courriel, les adultes, les nuits et le sous-total doivent être valides.');
        }

        if (Dates::lire($arrivee) === null || Dates::lire($dateJour) === null) {
            throw new InvalidArgumentException('La date d’arrivée et la date du jour doivent être valides.');
        }

        $pourcentageLongueDuree = 0;
        if ($nombreNuits >= 14) {
            $pourcentageLongueDuree = 15;
        } elseif ($nombreNuits >= 7) {
            $pourcentageLongueDuree = 10;
        }

        $pourcentageFidelite = 0;
        if (!$contientHauteSaison) {
            $sejoursTermines = $this->reservations->compterSejoursTermines($courriel, $dateJour);
            if ($sejoursTermines >= 5) {
                $pourcentageFidelite = 8;
            } elseif ($sejoursTermines >= 2) {
                $pourcentageFidelite = 5;
            }
        }

        if ($pourcentageLongueDuree > 0 && $pourcentageLongueDuree >= $pourcentageFidelite) {
            $typeRemise = 'longue_duree';
            $pourcentageRemise = $pourcentageLongueDuree;
        } elseif ($pourcentageFidelite > 0) {
            $typeRemise = 'fidelite';
            $pourcentageRemise = $pourcentageFidelite;
        } else {
            $typeRemise = 'aucune';
            $pourcentageRemise = 0;
        }

        $remise = intdiv($sousTotal, 100) * $pourcentageRemise
            + intdiv(($sousTotal % 100) * $pourcentageRemise + 50, 100);
        $net = $sousTotal - $remise;
        $taxe = 2000 * $adultes * min($nombreNuits, 7);
        $total = $net + $taxe;

        if (Dates::ecartJours($dateJour, $arrivee) < 7) {
            $acompte = $net;
        } else {
            $milliersAcompte = intdiv($net, 10000) * 3
                + intdiv(($net % 10000) * 3 + 9999, 10000);
            $acompte = min($net, $milliersAcompte * 1000);
        }

        return [
            'nombre_nuits' => $nombreNuits,
            'sous_total' => $sousTotal,
            'remise_type' => $typeRemise,
            'remise_pourcentage' => $pourcentageRemise,
            'remise_montant' => $remise,
            'net' => $net,
            'taxe' => $taxe,
            'total' => $total,
            'acompte' => $acompte,
        ];
    }
}
