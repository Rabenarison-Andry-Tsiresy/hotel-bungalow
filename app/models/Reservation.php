<?php
declare(strict_types=1);

namespace app\models;

use PDO;

final class Reservation
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function listerAvecBungalow(): array
    {
        $requete = $this->db->query(
            'SELECT r.id, b.nom AS bungalow, r.nom_client, r.arrivee, r.depart,
                    r.net, r.verse, r.statut, r.penalite, r.remboursement
             FROM reservation AS r
             JOIN bungalow AS b ON b.id = r.id_bungalow
             ORDER BY r.arrivee, r.id'
        );

        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }
}
