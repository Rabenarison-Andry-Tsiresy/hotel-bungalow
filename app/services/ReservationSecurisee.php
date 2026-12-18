<?php
declare(strict_types=1);

namespace app\services;

use app\models\Bungalow;
use app\models\Fermeture;
use app\models\Reservation;
use app\models\ReservationDisponibilite;
use Bungalows\Dates;
use PDO;
use PDOException;
use RuntimeException;
use Throwable;

final class ReservationSecurisee
{
    private PDO $db;
    private Bungalow $bungalows;
    private Reservation $reservations;
    private Demande $demande;
    private Disponibilite $disponibilite;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->bungalows = new Bungalow($db);
        $this->reservations = new Reservation($db);
        $this->demande = new Demande($this->bungalows);
        $this->disponibilite = new Disponibilite(
            new ReservationDisponibilite($db),
            new Fermeture($db)
        );
    }

    /**
     * Revalide et recalcule la demande avant de l'insérer sous verrou d'écriture.
     *
     * @return array{succes: bool, erreurs: list<string>, id?: int, devis?: array}
     */
    public function reserver(
        int $idBungalow,
        string $nomClient,
        string $courriel,
        string $arrivee,
        string $depart,
        int $adultes,
        int $enfants,
        string $dateJour
    ): array {
        try {
            $this->db->exec('BEGIN IMMEDIATE');
        } catch (PDOException $exception) {
            if ($this->estVerrouOccupe($exception)) {
                return [
                    'succes' => false,
                    'erreurs' => ['Une autre réservation est en cours. Veuillez réessayer.'],
                ];
            }

            throw $exception;
        }

        $transactionActive = true;

        try {
            $erreurs = $this->demande->verifier(
                $arrivee,
                $depart,
                $dateJour,
                $adultes,
                $enfants,
                $idBungalow
            );

            if ($erreurs === []) {
                $nombreNuits = Dates::ecartJours($arrivee, $depart);
                $minimum = Tarification::dureeMinimale($arrivee, $depart);
                if ($nombreNuits < $minimum) {
                    $erreurs[] = "Le séjour doit durer au moins $minimum nuit(s).";
                }
            }

            if ($erreurs === [] && !$this->disponibilite->estDisponible(
                $idBungalow,
                $arrivee,
                $depart
            )) {
                $erreurs[] = 'Le bungalow n’est pas disponible pour ces dates.';
            }

            if ($erreurs !== []) {
                $this->db->exec('ROLLBACK');
                $transactionActive = false;

                return ['succes' => false, 'erreurs' => $erreurs];
            }

            $bungalow = $this->bungalows->trouverParId($idBungalow);
            if ($bungalow === null) {
                throw new RuntimeException('Le bungalow validé est introuvable.');
            }

            $devisNuits = Tarification::devis(
                (int) $bungalow['prix_base'],
                $arrivee,
                $depart
            );
            $courrielDevis = trim($courriel) !== '' ? trim($courriel) : 'inconnu@exemple.mg';
            $avantages = (new TarificationAvantages($this->reservations))->calculer(
                $courrielDevis,
                $arrivee,
                $dateJour,
                $adultes,
                $devisNuits['nuits'],
                $devisNuits['sous_total'],
                $devisNuits['nuits_haute_saison'] > 0
            );

            $idReservation = $this->reservations->inserer(
                $idBungalow,
                trim($nomClient),
                $courrielDevis,
                $arrivee,
                $depart,
                $adultes,
                $enfants,
                $avantages['net'],
                $avantages['taxe'],
                $avantages['acompte'],
                $dateJour
            );

            $this->db->exec('COMMIT');
            $transactionActive = false;

            return [
                'succes' => true,
                'erreurs' => [],
                'id' => $idReservation,
                'devis' => $avantages,
            ];
        } catch (Throwable $exception) {
            if ($transactionActive) {
                $this->db->exec('ROLLBACK');
            }

            throw $exception;
        }
    }

    private function estVerrouOccupe(PDOException $exception): bool
    {
        $code = $exception->errorInfo[1] ?? null;

        return $code !== null && in_array((int) $code, [5, 6], true);
    }
}
