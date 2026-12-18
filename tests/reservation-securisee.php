<?php
declare(strict_types=1);

use app\models\Reservation;
use app\services\ReservationSecurisee;
use Bungalows\Base;

require_once __DIR__ . '/../vendor/autoload.php';

$db = Base::enMemoire();
$db->exec(file_get_contents(__DIR__ . '/../seed.sql'));
$reservations = new Reservation($db);
$service = new ReservationSecurisee($db);

$verifierEgal = static function (string $nom, $obtenu, $attendu): void {
    if ($obtenu !== $attendu) {
        throw new RuntimeException(
            $nom . "\nAttendu : " . var_export($attendu, true) . "\nObtenu : " . var_export($obtenu, true)
        );
    }
};

$demande = [
    2,
    'Client de test',
    'client@exemple.mg',
    '2027-02-10',
    '2027-02-12',
    2,
    0,
    '2026-12-18',
];
$resultat = $service->reserver(...$demande);
$verifierEgal('La réservation valide est enregistrée', $resultat['succes'], true);

$reservation = $reservations->trouverParId($resultat['id']);
if ($reservation === null) {
    throw new RuntimeException('La réservation confirmée doit pouvoir être relue.');
}
$verifierEgal('Le net est recalculé', (int) $reservation['net'], 360000);
$verifierEgal('La taxe est recalculée', (int) $reservation['taxe'], 8000);
$verifierEgal('Le versement correspond à l’acompte recalculé', (int) $reservation['verse'], 108000);

$refusDouble = $service->reserver(...$demande);
$verifierEgal('Une seconde réservation identique est refusée', $refusDouble['succes'], false);

$refusCapacite = $service->reserver(
    1,
    'Client de test',
    'client@exemple.mg',
    '2027-04-10',
    '2027-04-12',
    2,
    1,
    '2026-12-18'
);
$verifierEgal('Les contrôles de capacité sont rejoués', $refusCapacite['succes'], false);

$refusDate = $service->reserver(
    2,
    'Client de test',
    'client@exemple.mg',
    '2027-02-30',
    '2027-03-02',
    2,
    0,
    '2026-12-18'
);
$verifierEgal('Les dates sont revalidées à la réservation', $refusDate['succes'], false);
$verifierEgal('Une date invalide produit un refus prioritaire', count($refusDate['erreurs']), 1);

$refusSansAdulte = $service->reserver(
    2,
    'Client de test',
    'client@exemple.mg',
    '2027-06-10',
    '2027-06-12',
    0,
    0,
    '2026-12-18'
);
$verifierEgal('La règle du nombre minimal d’adultes est rejouée', $refusSansAdulte['succes'], false);

$refusMinimum = $service->reserver(
    2,
    'Client de test',
    'client@exemple.mg',
    '2027-12-24',
    '2027-12-27',
    2,
    0,
    '2026-12-18'
);
$verifierEgal('Le séjour minimal est recalculé', $refusMinimum['succes'], false);

$db->exec(
    "INSERT INTO reservation
        (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
     VALUES
        (2, 'Client annulé', 'annule@exemple.mg', '2027-04-10', '2027-04-12', 2, 0, 'ANNULEE', 0, 0, 0, '2026-12-18')"
);
$apresAnnulation = $service->reserver(
    2,
    'Nouveau client',
    'nouveau@exemple.mg',
    '2027-04-10',
    '2027-04-12',
    2,
    0,
    '2026-12-18'
);
$verifierEgal('Une réservation annulée ne bloque pas les dates', $apresAnnulation['succes'], true);

$db->exec(
    "CREATE TRIGGER test_echec_insertion
     BEFORE INSERT ON reservation
     WHEN NEW.email = 'erreur@exemple.mg'
     BEGIN
         SELECT RAISE(ABORT, 'Erreur de test');
     END"
);
$erreurRemontee = false;
try {
    $service->reserver(
        2,
        'Client erreur',
        'erreur@exemple.mg',
        '2027-05-10',
        '2027-05-12',
        2,
        0,
        '2026-12-18'
    );
} catch (PDOException $exception) {
    $erreurRemontee = true;
}
$verifierEgal('Une erreur SQL remonte à l’appelant', $erreurRemontee, true);
$db->exec('DROP TRIGGER test_echec_insertion');

$apresErreur = $service->reserver(
    2,
    'Client après erreur',
    'apres-erreur@exemple.mg',
    '2027-05-10',
    '2027-05-12',
    2,
    0,
    '2026-12-18'
);
$verifierEgal('La transaction est libérée après une exception', $apresErreur['succes'], true);

echo "Réservation, recalcul, refus et rollback vérifiés.\n";
