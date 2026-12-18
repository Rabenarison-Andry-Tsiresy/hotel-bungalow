<?php
declare(strict_types=1);

namespace app\models;

use PDO;

final class Bungalow
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function trouverParId(int $id): ?array
    {
        $requete = $this->db->prepare('SELECT id, nom, capacite, prix_base FROM bungalow WHERE id = :id');
        $requete->bindValue(':id', $id, PDO::PARAM_INT);
        $requete->execute();

        $bungalow = $requete->fetch(PDO::FETCH_ASSOC);
        return $bungalow === false ? null : $bungalow;
    }
}
