<?php
declare(strict_types=1);

namespace Bungalows\Models;

use PDO;

final class Fermeture
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function compterEnConflit(int $idBungalow, string $arrivee, string $depart): int
    {
        $requete = $this->db->prepare(
            'SELECT COUNT(*) FROM fermeture
             WHERE id_bungalow = :id_bungalow
               AND debut < :depart
               AND fin > :arrivee'
        );
        $requete->bindValue(':id_bungalow', $idBungalow, PDO::PARAM_INT);
        $requete->bindValue(':arrivee', $arrivee, PDO::PARAM_STR);
        $requete->bindValue(':depart', $depart, PDO::PARAM_STR);
        $requete->execute();

        return (int) $requete->fetchColumn();
    }
}
