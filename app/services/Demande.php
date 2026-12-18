<?php
declare(strict_types=1);

namespace app\services;

use app\models\Bungalow;
use Bungalows\Dates;

final class Demande
{
    private Bungalow $bungalows;

    public function __construct(Bungalow $bungalows)
    {
        $this->bungalows = $bungalows;
    }

    /**
     * Valide un séjour pour le bungalow sélectionné et une date du jour fournie.
     *
     * @return list<string> Les refus, ou une liste vide si la demande est valide.
     */
    public function verifier(
        string $arrivee,
        string $depart,
        string $jour,
        int $adultes,
        int $enfants,
        int $idBungalow
    ): array {
        $erreurDate = self::verifierDates($arrivee, $depart, $jour);
        if ($erreurDate !== null) {
            return [$erreurDate];
        }

        $bungalow = $this->bungalows->trouverParId($idBungalow);
        if ($bungalow === null) {
            return ['Le bungalow sélectionné est inconnu.'];
        }
        $capacite = (int) $bungalow['capacite'];

        $erreurs = [];
        $nuits = Dates::ecartJours($arrivee, $depart);
        if ($nuits > 30) {
            $erreurs[] = 'Le séjour ne peut pas dépasser 30 nuits.';
        }
        if ($adultes < 1) {
            $erreurs[] = 'Le séjour doit comprendre au moins un adulte.';
        }
        if ($enfants < 0) {
            $erreurs[] = "Le nombre d'enfants doit être positif ou nul.";
        }
        if ($adultes >= 0 && $enfants >= 0) {
            $placesEnfants = intdiv($enfants, 2) + $enfants % 2;
            if ($adultes > $capacite - $placesEnfants) {
                $erreurs[] = "La capacité du bungalow est dépassée ($capacite places).";
            }
        }

        return $erreurs;
    }

    /** Retourne le premier refus sur les dates, ou null si elles sont valides. */
    public function verifierDates(string $arrivee, string $depart, string $jour): ?string
    {
        if (Dates::lire($arrivee) === null) {
            return "Date d'arrivée invalide. Utilisez le format AAAA-MM-JJ.";
        }
        if (Dates::lire($depart) === null) {
            return 'Date de départ invalide. Utilisez le format AAAA-MM-JJ.';
        }
        if (Dates::lire($jour) === null) {
            return 'Date du jour invalide. Utilisez le format AAAA-MM-JJ.';
        }
        if ($arrivee < $jour) {
            return "La date d'arrivée est dans le passé.";
        }
        if ($depart <= $arrivee) {
            return "La date de départ doit être strictement après l'arrivée.";
        }

        return null;
    }
}
