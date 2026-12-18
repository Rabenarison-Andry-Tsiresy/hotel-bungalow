<?php
declare(strict_types=1);

namespace Bungalows;

final class ValidationDemande
{
    /** Retourne le premier refus sur les dates, ou null si elles sont valides. */
    public static function verifierDates(string $arrivee, string $depart, string $jour): ?string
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
