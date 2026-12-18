<?php
declare(strict_types=1);

use app\models\Reservation;
use Bungalows\Base;

require_once __DIR__ . '/../vendor/autoload.php';

$db = Base::enMemoire();
$db->exec(file_get_contents(__DIR__ . '/../seed.sql'));
$reservations = new Reservation($db);

$id = $reservations->inserer(
    2,
    'Client de test',
    'client@exemple.mg',
    '2028-01-10',
    '2028-01-12',
    2,
    1,
    300000,
    8000,
    90000,
    '2026-12-18'
);
$reservation = $reservations->trouverParId($id);

if ($id < 1 || $reservation === null) {
    throw new RuntimeException('La réservation insérée doit être lisible par son identifiant.');
}

foreach ([
    'id_bungalow' => 2,
    'nom_client' => 'Client de test',
    'email' => 'client@exemple.mg',
    'statut' => 'CONFIRMEE',
    'net' => 300000,
    'taxe' => 8000,
    'verse' => 90000,
] as $champ => $attendu) {
    if ($reservation[$champ] != $attendu) {
        throw new RuntimeException("Valeur incorrecte pour $champ.");
    }
}

if ($reservations->trouverParId($id + 100) !== null) {
    throw new RuntimeException('Une réservation inconnue doit retourner null.');
}

echo "Insertion et lecture d'une réservation vérifiées.\n";
