<?php
declare(strict_types=1);

use app\models\Reservation;
use app\models\ReservationDisponibilite;
use app\services\ReservationSecurisee;

require_once __DIR__ . '/vendor/autoload.php';

$cheminBase = tempnam(sys_get_temp_dir(), 'bungalows-concurrence-');
if ($cheminBase === false) {
    throw new RuntimeException('Impossible de créer la base temporaire du test.');
}

$db1 = null;
$db2 = null;
$reservations1 = null;
$reservations2 = null;
$disponibilite1 = null;
$disponibilite2 = null;
$reservationSecurisee = null;

try {
    $ouvrirConnexion = static function (string $chemin): \PDO {
        $db = new \PDO('sqlite:' . $chemin);
        $db->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        $db->setAttribute(\PDO::ATTR_DEFAULT_FETCH_MODE, \PDO::FETCH_ASSOC);
        $db->exec('PRAGMA foreign_keys = ON');
        return $db;
    };

    $db1 = $ouvrirConnexion($cheminBase);
    $db1->exec(file_get_contents(__DIR__ . '/schema.sql'));
    $db1->exec(file_get_contents(__DIR__ . '/seed.sql'));
    $db2 = $ouvrirConnexion($cheminBase);
    $db2->exec('PRAGMA busy_timeout = 100');

    $reservations1 = new Reservation($db1);
    $reservations2 = new Reservation($db2);
    $disponibilite1 = new ReservationDisponibilite($db1);
    $disponibilite2 = new ReservationDisponibilite($db2);

    $arriveeSansVerrou = '2028-01-10';
    $departSansVerrou = '2028-01-12';
    if ($disponibilite1->compterEnConflit(1, $arriveeSansVerrou, $departSansVerrou) !== 0
        || $disponibilite2->compterEnConflit(1, $arriveeSansVerrou, $departSansVerrou) !== 0) {
        throw new RuntimeException('Les deux demandes sans verrou devraient initialement voir le bungalow libre.');
    }

    $reservations1->inserer(
        1, 'Client 1', 'client1@exemple.mg', $arriveeSansVerrou, $departSansVerrou,
        2, 0, 100000, 8000, 30000, '2027-12-01'
    );
    $reservations2->inserer(
        1, 'Client 2', 'client2@exemple.mg', $arriveeSansVerrou, $departSansVerrou,
        2, 0, 100000, 8000, 30000, '2027-12-01'
    );

    $conflitsSansVerrou = $disponibilite1->compterEnConflit(1, $arriveeSansVerrou, $departSansVerrou);
    if ($conflitsSansVerrou !== 2) {
        throw new RuntimeException('Le scénario sans verrou doit produire deux réservations qui se chevauchent.');
    }
    echo "Sans verrou : les deux demandes voient le bungalow libre, puis créent deux réservations en conflit.\n";

    $arriveeVerrouillee = '2028-02-10';
    $departVerrouillee = '2028-02-12';
    $transactionActive = false;
    $db1->exec('BEGIN IMMEDIATE');
    $transactionActive = true;

    try {
        if ($disponibilite1->compterEnConflit(1, $arriveeVerrouillee, $departVerrouillee) !== 0) {
            throw new RuntimeException('Le scénario protégé doit commencer avec une période libre.');
        }

        $reservations1->inserer(
            1, 'Client 1', 'client1@exemple.mg', $arriveeVerrouillee, $departVerrouillee,
            2, 0, 100000, 8000, 30000, '2027-12-01'
        );

        $reservationSecurisee = new ReservationSecurisee($db2);
        $refusPendantVerrou = $reservationSecurisee->reserver(
            1,
            'Client 2',
            'client2@exemple.mg',
            $arriveeVerrouillee,
            $departVerrouillee,
            2,
            0,
            '2027-12-01'
        );
        if ($refusPendantVerrou['succes'] || $refusPendantVerrou['erreurs'] === []) {
            throw new RuntimeException('La seconde demande doit être refusée pendant le verrou immédiat.');
        }

        $db1->exec('COMMIT');
        $transactionActive = false;
    } finally {
        if ($transactionActive) {
            $db1->exec('ROLLBACK');
        }
    }

    $refusApresCommit = $reservationSecurisee->reserver(
        1,
        'Client 2',
        'client2@exemple.mg',
        $arriveeVerrouillee,
        $departVerrouillee,
        2,
        0,
        '2027-12-01'
    );
    if ($refusApresCommit['succes']
        || $disponibilite2->compterEnConflit(1, $arriveeVerrouillee, $departVerrouillee) !== 1) {
        throw new RuntimeException('Après le commit, une seule réservation protégée doit exister.');
    }

    echo "BEGIN IMMEDIATE : la seconde demande est refusée pendant le verrou et après le premier commit.\n";
} finally {
    unset($reservationSecurisee, $disponibilite1, $disponibilite2, $reservations1, $reservations2, $db1, $db2);
    gc_collect_cycles();

    foreach ([$cheminBase, $cheminBase . '-journal', $cheminBase . '-wal', $cheminBase . '-shm'] as $fichier) {
        if (file_exists($fichier) && !unlink($fichier)) {
            throw new RuntimeException("Impossible de supprimer le fichier temporaire $fichier.");
        }
    }
}
