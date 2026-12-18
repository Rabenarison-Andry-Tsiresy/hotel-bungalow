<?php
declare(strict_types=1);

use app\models\Bungalow;
use app\models\Fermeture;
use app\models\ReservationDisponibilite;
use app\services\Disponibilite;
use app\services\ProchaineArriveeLibre;
use Bungalows\Base;

require_once __DIR__ . '/../vendor/autoload.php';

$db = Base::enMemoire();
$db->exec(file_get_contents(__DIR__ . '/../seed.sql'));
$bungalows = new Bungalow($db);
$service = new ProchaineArriveeLibre(
    new Disponibilite(new ReservationDisponibilite($db), new Fermeture($db)),
    $bungalows
);

$verifier = static function (string $cas, ?string $obtenu, ?string $attendu): void {
    if ($obtenu !== $attendu) {
        throw new RuntimeException($cas . ': attendu ' . var_export($attendu, true)
            . ', obtenu ' . var_export($obtenu, true));
    }
};

$verifier('Une nuit avant une réservation existante', $service->trouver(3, 1, '2027-02-01'), '2027-02-01');
$verifier('Une nuit après un séjour déjà réservé', $service->trouver(3, 1, '2027-02-02'), '2027-02-09');
$verifier('Trois nuits consécutives évitent la réservation', $service->trouver(3, 3, '2027-02-07'), '2027-02-09');
$verifier('Une nuit évite toute la fermeture', $service->trouver(2, 1, '2027-03-01'), '2027-03-08');
$verifier('Deux nuits évitent toute la fermeture', $service->trouver(2, 2, '2027-02-28'), '2027-03-08');

$db->exec("INSERT INTO fermeture (id_bungalow, debut, fin, motif)
           VALUES (2, '2027-03-08', '2028-03-08', 'Test horizon')");
$verifier('La recherche s’arrête à un an', $service->trouver(2, 1, '2027-03-01'), null);

$erreurDuree = false;
try {
    $service->trouver(2, 0, '2027-03-01');
} catch (InvalidArgumentException $exception) {
    $erreurDuree = true;
}
if (!$erreurDuree) {
    throw new RuntimeException('Une durée nulle doit être refusée.');
}

echo "Recherche d’arrivée libre vérifiée pour plusieurs durées, réservations, fermeture et horizon.\n";
