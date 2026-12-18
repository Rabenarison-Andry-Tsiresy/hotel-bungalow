<?php
declare(strict_types=1);

use app\models\Reservation;
use Bungalows\Base;
use app\services\TarificationAvantages;

require_once __DIR__ . '/../vendor/autoload.php';

$db = Base::enMemoire();
$db->exec(file_get_contents(__DIR__ . '/../seed.sql'));
$db->exec(
    "INSERT INTO reservation
        (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
     VALUES
        (3, 'Randria Faly', 'faly@exemple.mg', '2026-10-01', '2026-10-05', 2, 0, 'ANNULEE', 0, 0, 0, '2026-09-01')"
);
$reservations = new Reservation($db);
$tarification = new TarificationAvantages($reservations);

$verifierEgal = static function (string $nom, $obtenu, $attendu): void {
    if ($obtenu !== $attendu) {
        throw new RuntimeException(
            $nom . "\nAttendu : " . var_export($attendu, true) . "\nObtenu : " . var_export($obtenu, true)
        );
    }
};

$cas = [
    'A' => ['inconnu@exemple.mg', '2027-02-04', '2026-12-18', 2, 3, 612000, false, 'aucune', 0, 0, 612000, 12000, 624000, 184000],
    'B' => ['inconnu@exemple.mg', '2027-02-08', '2026-12-18', 2, 7, 1332000, false, 'longue_duree', 10, 133200, 1198800, 28000, 1226800, 360000],
    'C' => [' FALY@EXEMPLE.MG ', '2027-02-08', '2026-12-18', 2, 7, 1332000, false, 'longue_duree', 10, 133200, 1198800, 28000, 1226800, 360000],
    'D' => ['faly@exemple.mg', '2027-02-08', '2026-12-18', 3, 5, 936000, false, 'fidelite', 8, 74880, 861120, 30000, 891120, 259000],
    'D2' => ['rakoto@exemple.mg', '2027-02-08', '2026-12-18', 2, 5, 936000, false, 'fidelite', 5, 46800, 889200, 20000, 909200, 267000],
    'E' => ['faly@exemple.mg', '2027-07-13', '2026-12-18', 2, 5, 1350000, true, 'aucune', 0, 0, 1350000, 20000, 1370000, 405000],
    'F' => ['inconnu@exemple.mg', '2027-03-01', '2026-12-18', 2, 14, 3700000, false, 'longue_duree', 15, 555000, 3145000, 28000, 3173000, 944000],
    'G' => ['inconnu@exemple.mg', '2027-03-01', '2027-02-26', 2, 10, 2600000, false, 'longue_duree', 10, 260000, 2340000, 28000, 2368000, 2340000],
    'H' => ['inconnu@exemple.mg', '2027-12-28', '2026-12-18', 2, 6, 1728000, true, 'aucune', 0, 0, 1728000, 24000, 1752000, 519000],
];

foreach ($cas as $nom => $donnees) {
    [
        $courriel,
        $arrivee,
        $dateJour,
        $adultes,
        $nuits,
        $sousTotal,
        $hauteSaison,
        $typeRemise,
        $pourcentage,
        $remise,
        $net,
        $taxe,
        $total,
        $acompte,
    ] = $donnees;

    $resultat = $tarification->calculer(
        $courriel,
        $arrivee,
        $dateJour,
        $adultes,
        $nuits,
        $sousTotal,
        $hauteSaison
    );

    foreach ([
        'remise_type' => $typeRemise,
        'remise_pourcentage' => $pourcentage,
        'remise_montant' => $remise,
        'net' => $net,
        'taxe' => $taxe,
        'total' => $total,
        'acompte' => $acompte,
    ] as $cle => $attendu) {
        $verifierEgal($nom . ' ' . $cle, $resultat[$cle], $attendu);
    }
}

$verifierEgal(
    'Le courriel est insensible aux majuscules et espaces',
    $reservations->compterSejoursTermines(' FALY@EXEMPLE.MG ', '2026-12-18'),
    5
);
$verifierEgal(
    'Le départ doit être atteint à la date du jour',
    $reservations->compterSejoursTermines('faly@exemple.mg', '2026-02-01'),
    2
);
$verifierEgal(
    'Un séjour dont le départ est aujourd’hui compte',
    $reservations->compterSejoursTermines('faly@exemple.mg', '2026-02-19'),
    3
);
$verifierEgal(
    'Une réservation annulée ne compte pas comme séjour terminé',
    $reservations->compterSejoursTermines('faly@exemple.mg', '2026-12-18'),
    5
);

$remiseArrondie = $tarification->calculer(
    'rakoto@exemple.mg',
    '2027-02-08',
    '2026-12-18',
    1,
    3,
    110,
    false
);
$verifierEgal('La remise de 5,5 Ar est arrondie à 6 Ar', $remiseArrondie['remise_montant'], 6);

$acompteSeptJours = $tarification->calculer(
    'inconnu@exemple.mg',
    '2027-03-08',
    '2027-03-01',
    2,
    3,
    612000,
    false
);
$verifierEgal('À exactement sept jours, seul l’acompte est dû', $acompteSeptJours['acompte'], 184000);

$acompteLimite = $tarification->calculer(
    'inconnu@exemple.mg',
    '2027-03-08',
    '2026-12-18',
    1,
    1,
    100,
    false
);
$verifierEgal('L’acompte ne dépasse pas le net', $acompteLimite['acompte'], 100);

echo count($cas) . " devis, 4 comptages de séjours et 3 cas limites vérifiés.\n";
