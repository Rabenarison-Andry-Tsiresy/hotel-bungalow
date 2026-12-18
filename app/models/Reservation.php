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

    public function compterSejoursTermines(string $courriel, string $dateJour): int
    {
        $requete = $this->db->prepare(
            "SELECT COUNT(*) FROM reservation
             WHERE LOWER(TRIM(email)) = :courriel
               AND statut = 'CONFIRMEE'
               AND depart <= :date_jour"
        );
        $requete->bindValue(':courriel', strtolower(trim($courriel)), PDO::PARAM_STR);
        $requete->bindValue(':date_jour', $dateJour, PDO::PARAM_STR);
        $requete->execute();

        return (int) $requete->fetchColumn();
    }
}
