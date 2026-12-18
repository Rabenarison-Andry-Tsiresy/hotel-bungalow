<?php
declare(strict_types=1);

namespace app\models;

use PDO;

final class ReservationDisponibilite
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function compterEnConflit(
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $idReservationIgnoree = null
    ): int {
        $sql = "SELECT COUNT(*) FROM reservation
            WHERE id_bungalow = :id_bungalow
              AND statut = 'CONFIRMEE'
              AND arrivee < :depart
              AND depart > :arrivee";

        if ($idReservationIgnoree !== null) {
            $sql .= ' AND id != :id_reservation_ignoree';
        }

        $requete = $this->db->prepare($sql);
        $requete->bindValue(':id_bungalow', $idBungalow, PDO::PARAM_INT);
        $requete->bindValue(':arrivee', $arrivee, PDO::PARAM_STR);
        $requete->bindValue(':depart', $depart, PDO::PARAM_STR);

        if ($idReservationIgnoree !== null) {
            $requete->bindValue(':id_reservation_ignoree', $idReservationIgnoree, PDO::PARAM_INT);
        }

        $requete->execute();

        return (int) $requete->fetchColumn();
    }
}
