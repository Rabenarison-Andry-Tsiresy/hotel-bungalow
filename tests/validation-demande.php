<?php
declare(strict_types=1);

use app\models\Bungalow;
use Bungalows\Base;
use Bungalows\Demande;

require_once __DIR__ . '/../vendor/autoload.php';

$surDisque = ($argv[1] ?? null) === '--sqlite';
$db = $surDisque ? Base::ouvrir() : Base::enMemoire();
if (!$surDisque) {
    $db->exec(file_get_contents(__DIR__ . '/../seed.sql'));
}
$demande = new Demande(new Bungalow($db));
$ylang = 1;
$vanille = 2;

$jour = '2026-12-18';
$arrivee = '2027-02-10';
$depart = '2027-02-13';
$dateArriveeInvalide = "Date d'arrivée invalide. Utilisez le format AAAA-MM-JJ.";
$ordreDates = "La date de départ doit être strictement après l'arrivée.";
$duree = 'Le séjour ne peut pas dépasser 30 nuits.';
$adulte = 'Le séjour doit comprendre au moins un adulte.';
$capaciteYlang = 'La capacité du bungalow est dépassée (2 places).';
$capaciteVanille = 'La capacité du bungalow est dépassée (4 places).';

// Chaque cas contient les arguments de verifier(), puis la liste exacte des refus attendus.
$cas = [
    // Les huit jeux d'essai R1, R3 et R4 du sujet.
    'Ylang, 2 adultes et 1 enfant' => [[$arrivee, $depart, $jour, 2, 1, $ylang], [$capaciteYlang]],
    'Vanille, 2 adultes et 4 enfants' => [[$arrivee, $depart, $jour, 2, 4, $vanille], []],
    'Vanille, 2 adultes et 5 enfants' => [[$arrivee, $depart, $jour, 2, 5, $vanille], [$capaciteVanille]],
    'Séjour sans adulte' => [[$arrivee, $depart, $jour, 0, 1, $vanille], [$adulte]],
    '30 février' => [['2027-02-30', '2027-03-04', $jour, 2, 0, $vanille], [$dateArriveeInvalide]],
    'Départ égal à l’arrivée' => [[$arrivee, $arrivee, $jour, 2, 0, $vanille], [$ordreDates]],
    'Séjour de 31 nuits' => [[$arrivee, '2027-03-13', $jour, 2, 0, $vanille], [$duree]],
    'Arrivée dans le passé' => [
        ['2026-12-10', '2026-12-12', $jour, 2, 0, $ylang],
        ["La date d'arrivée est dans le passé."],
    ],

    // Bornes et priorité des refus.
    'Arrivée aujourd’hui' => [[$jour, '2026-12-19', $jour, 2, 0, $ylang], []],
    'Séjour de 30 nuits' => [[$arrivee, '2027-03-12', $jour, 2, 0, $vanille], []],
    'Départ avant l’arrivée' => [[$arrivee, '2027-02-09', $jour, 2, 0, $vanille], [$ordreDates]],
    'Mois sur un seul chiffre' => [['2027-2-10', $depart, $jour, 2, 0, $vanille], [$dateArriveeInvalide]],
    'Année bissextile' => [['2028-02-29', '2028-03-01', $jour, 2, 0, $vanille], []],
    'Année zéro' => [['0000-02-10', $depart, $jour, 2, 0, $vanille], [$dateArriveeInvalide]],
    'Octet nul dans la date' => [[$arrivee . "\0", $depart, $jour, 2, 0, $vanille], [$dateArriveeInvalide]],
    'Départ invalide prioritaire sur les autres refus' => [
        [$arrivee, '2027-04-31', $jour, 0, 10, $vanille],
        ['Date de départ invalide. Utilisez le format AAAA-MM-JJ.'],
    ],
    'Date de simulation invalide' => [
        [$arrivee, $depart, '2026-02-29', 2, 0, $vanille],
        ['Date du jour invalide. Utilisez le format AAAA-MM-JJ.'],
    ],
    'Refus cumulés de durée, adulte et capacité' => [
        [$arrivee, '2027-03-13', $jour, 0, 10, $vanille],
        [$duree, $adulte, $capaciteVanille],
    ],
    'Nombre négatif d’enfants' => [
        [$arrivee, $depart, $jour, 2, -1, $vanille],
        ["Le nombre d'enfants doit être positif ou nul."],
    ],
    'Bungalow inconnu' => [
        [$arrivee, $depart, $jour, 2, 0, 0],
        ['Le bungalow sélectionné est inconnu.'],
    ],
    'Date invalide prioritaire sur le bungalow inconnu' => [
        ['2027-02-30', $depart, $jour, 2, 0, 0],
        [$dateArriveeInvalide],
    ],
];

$echecs = 0;
foreach ($cas as $nom => [$arguments, $attendu]) {
    $obtenu = $demande->verifier(...$arguments);
    if ($obtenu !== $attendu) {
        ++$echecs;
        fwrite(STDERR, "$nom\nAttendu : " . var_export($attendu, true) . "\nObtenu : " . var_export($obtenu, true) . "\n");
    }
}

printf("%d/%d cas de validation réussis.\n", count($cas) - $echecs, count($cas));
exit($echecs === 0 ? 0 : 1);
