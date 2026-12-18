<?php
declare(strict_types=1);

namespace app\services;

use app\models\Bungalow;
use Bungalows\Dates;
use InvalidArgumentException;

final class ProchaineArriveeLibre
{
    private Disponibilite $disponibilite;
    private Bungalow $bungalows;

    public function __construct(Disponibilite $disponibilite, Bungalow $bungalows)
    {
        $this->disponibilite = $disponibilite;
        $this->bungalows = $bungalows;
    }

    /**
     * Cherche une arrivée dont toutes les nuits du séjour sont disponibles.
     * L'horizon comprend les dates de début incluses jusqu'à la veille de son anniversaire annuel.
     */
    public function trouver(int $idBungalow, int $nombreNuits, string $dateDebut): ?string
    {
        if ($idBungalow < 1 || $this->bungalows->trouverParId($idBungalow) === null) {
            throw new InvalidArgumentException('Le bungalow sélectionné est inconnu.');
        }
        if ($nombreNuits < 1) {
            throw new InvalidArgumentException('Le séjour doit durer au moins une nuit.');
        }

        $debut = Dates::lire($dateDebut);
        if ($debut === null) {
            throw new InvalidArgumentException('La date de début de recherche est invalide.');
        }

        $limite = $debut->modify('+1 year');
        for ($arrivee = $debut; $arrivee < $limite; $arrivee = $arrivee->modify('+1 day')) {
            $depart = $arrivee->modify('+' . $nombreNuits . ' days');
            $dateArrivee = $arrivee->format('Y-m-d');
            $dateDepart = $depart->format('Y-m-d');

            if ($this->disponibilite->estDisponible($idBungalow, $dateArrivee, $dateDepart)) {
                return $dateArrivee;
            }
        }

        return null;
    }
}
