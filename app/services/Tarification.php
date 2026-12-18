<?php
declare(strict_types=1);

namespace app\services;

use Bungalows\Dates;
use InvalidArgumentException;

final class Tarification
{
    public static function saison(string $nuit): string
    {
        $date = Dates::lire($nuit);
        if ($date === null) {
            throw new InvalidArgumentException('La nuit doit être une date valide au format AAAA-MM-JJ.');
        }

        $moisJour = $date->format('m-d');
        if (($moisJour >= '07-15' && $moisJour <= '09-15')
            || $moisJour >= '12-15'
            || $moisJour <= '01-05') {
            return 'haute';
        }

        if (($moisJour >= '05-01' && $moisJour <= '07-14')
            || ($moisJour >= '09-16' && $moisJour <= '11-30')) {
            return 'moyenne';
        }

        return 'basse';
    }

    public static function estHauteSaison(string $nuit): bool
    {
        return self::saison($nuit) === 'haute';
    }

    public static function prixNuit(int $prixBase, string $nuit): int
    {
        if ($prixBase <= 0) {
            throw new InvalidArgumentException('Le prix de base doit être positif.');
        }

        $date = Dates::lire($nuit);
        if ($date === null) {
            throw new InvalidArgumentException('La nuit doit être une date valide au format AAAA-MM-JJ.');
        }

        $saison = self::saison($nuit);
        $coefficientSaison = $saison === 'haute' ? 150 : ($saison === 'moyenne' ? 120 : 100);
        $coefficientWeekend = in_array($date->format('N'), ['5', '6'], true) ? 120 : 100;

        return intdiv($prixBase * $coefficientSaison * $coefficientWeekend + 5000, 10000);
    }

    public static function devis(int $prixBase, string $arrivee, string $depart): array
    {
        if ($prixBase <= 0 || Dates::lire($arrivee) === null || Dates::lire($depart) === null || $depart <= $arrivee) {
            throw new InvalidArgumentException('Le prix et la période du séjour doivent être valides.');
        }

        $nuits = [];
        $sousTotal = 0;
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $saison = self::saison($nuit);
            $weekend = in_array(Dates::lire($nuit)->format('N'), ['5', '6'], true);
            $prix = self::prixNuit($prixBase, $nuit);
            $nuits[] = [
                'date' => $nuit,
                'saison' => $saison,
                'weekend' => $weekend,
                'prix' => $prix,
            ];
            $sousTotal += $prix;
        }

        return [
            'nuits' => count($nuits),
            'sous_total' => $sousTotal,
            'detail' => $nuits,
            'nuits_haute_saison' => count(array_filter(
                $nuits,
                static fn (array $nuit): bool => $nuit['saison'] === 'haute'
            )),
        ];
    }

    public static function dureeMinimale(string $arrivee, string $depart): int
    {
        if (Dates::lire($arrivee) === null || Dates::lire($depart) === null || $depart <= $arrivee) {
            throw new InvalidArgumentException('La période du séjour doit contenir des dates valides.');
        }

        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $moisJour = substr($nuit, 5);
            if ($moisJour >= '12-24' || $moisJour <= '01-01') {
                return 5;
            }
        }

        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            if (self::estHauteSaison($nuit)) {
                return 3;
            }
        }

        return 1;
    }
}
