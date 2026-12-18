<?php
declare(strict_types=1);

namespace Bungalows;

use Bungalows\Models\Fermeture;
use Bungalows\Models\Reservation;
use InvalidArgumentException;

final class Disponibilite
{
    private Reservation $reservations;
    private Fermeture $fermetures;

    public function __construct(
        Reservation $reservations,
        Fermeture $fermetures
    ) {
        $this->reservations = $reservations;
        $this->fermetures = $fermetures;
    }

    public function estDisponible(
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $idReservationIgnoree = null
    ): bool {
        if ($idBungalow < 1 || ($idReservationIgnoree !== null && $idReservationIgnoree < 1)) {
            throw new InvalidArgumentException('Les identifiants doivent être des entiers positifs.');
        }

        $dateArrivee = Dates::lire($arrivee);
        $dateDepart = Dates::lire($depart);

        if ($dateArrivee === null || $dateDepart === null || $dateDepart <= $dateArrivee) {
            throw new InvalidArgumentException('La période demandée doit contenir deux dates valides et un départ après l’arrivée.');
        }

        return $this->reservations->compterEnConflit(
            $idBungalow,
            $arrivee,
            $depart,
            $idReservationIgnoree
        ) === 0
            && $this->fermetures->compterEnConflit($idBungalow, $arrivee, $depart) === 0;
    }
}
