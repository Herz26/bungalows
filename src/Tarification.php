<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Tarification
{
    public static function estHauteSaison(string $date): bool
    {
        $jour = substr($date, 5, 5);
        return ($jour >= '07-15' && $jour <= '09-15')
            || $jour >= '12-15'
            || $jour <= '01-05';
    }

    public static function estMoyenneSaison(string $date): bool
    {
        $jour = substr($date, 5, 5);
        return ($jour >= '05-01' && $jour <= '07-14')
            || ($jour >= '09-16' && $jour <= '11-30');
    }

    public static function prixNuit(int $prixBase, string $date): int
    {
        $saison = self::estHauteSaison($date) ? 150
            : (self::estMoyenneSaison($date) ? 120 : 100);

        $jourSemaine = (int) Dates::lire($date)->format('N');
        $weekEnd = $jourSemaine === 5 || $jourSemaine === 6 ? 120 : 100;

        return self::arrondir($prixBase * $saison * $weekEnd, 10000);
    }

    public static function dureeMinimal(string $arrivee, string $depart): int
    {
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $jour = substr($nuit, 5, 5);
            if ($jour >= '12-24' || $jour <= '01-01') {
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

    public static function nombreSejoursTermines(PDO $db, string $email, string $jour): int
    {
        $q = $db->prepare(
            "SELECT COUNT(*) FROM reservation
             WHERE statut = 'CONFIRMEE'
               AND LOWER(TRIM(email)) = LOWER(TRIM(:email))
               AND depart <= :jour"
        );
        $q->execute([':email' => trim($email), ':jour' => $jour]);
        return (int) $q->fetchColumn();
    }

    public static function devis(PDO $db, array $demande, array $bungalow, string $jour): array
    {
        $nuits = Dates::nuits($demande['arrivee'], $demande['depart']);
        $nombreNuits = count($nuits);

        $detail = [];
        $sousTotal = 0;
        $uneNuitHaute = false;
        foreach ($nuits as $nuit) {
            $prix = self::prixNuit((int) $bungalow['prix_base'], $nuit);
            $detail[] = [$nuit, $prix];
            $sousTotal += $prix;
            if (self::estHauteSaison($nuit)) {
                $uneNuitHaute = true;
            }
        }

        $remisePourcentage = 0;
        $typeRemise = 'aucune';
        if ($nombreNuits >= 14) {
            $remisePourcentage = 15;
            $typeRemise = 'longue durée';
        } elseif ($nombreNuits >= 7) {
            $remisePourcentage = 10;
            $typeRemise = 'longue durée';
        }

        $fidelitePourcentage = 0;
        if (!$uneNuitHaute) {
            $termines = self::nombreSejoursTermines($db, (string) $demande['email'], $jour);
            if ($termines >= 5) {
                $fidelitePourcentage = 8;
            } elseif ($termines >= 2) {
                $fidelitePourcentage = 5;
            }
        }

        if ($fidelitePourcentage > $remisePourcentage) {
            $remisePourcentage = $fidelitePourcentage;
            $typeRemise = 'fidélité';
        }

        $remise = $remisePourcentage > 0
            ? self::arrondir($sousTotal * $remisePourcentage, 100)
            : 0;
        $net = $sousTotal - $remise;

        $adultes = (int) $demande['adultes'];
        $taxe = 2000 * $adultes * min($nombreNuits, 7);
        $total = $net + $taxe;

        $acompte = self::acompte($net, $demande['arrivee'], $jour);

        $labelRemise = $remisePourcentage > 0
            ? $typeRemise . ' ' . $remisePourcentage . ' %'
            : 'aucune';

        return [
            'nuits' => $nombreNuits,
            'detail' => $detail,
            'sous_total' => $sousTotal,
            'remise_type' => $typeRemise,
            'remise_pourcentage' => $remisePourcentage,
            'remise' => $remise,
            'net' => $net,
            'taxe' => $taxe,
            'total' => $total,
            'acompte' => $acompte,
            'lignes' => [
                ['Nombre de nuits', $nombreNuits],
                ['Sous-total', $sousTotal],
                ['Remise', $labelRemise],
                ['Remise en ariary', $remise],
                ['Net', $net],
                ['Taxe de séjour', $taxe],
                ['Total', $total],
                ['Acompte', $acompte],
            ],
        ];
    }

    public static function acompte(int $net, string $arrivee, string $jour): int
    {
        $joursAvant = Dates::ecartJours($jour, $arrivee);
        if ($joursAvant >= 0 && $joursAvant < 7) {
            return $net;
        }

        $trentePourCent = intdiv($net * 30, 100);
        if (($net * 30) % 100 !== 0) {
            $trentePourCent++;
        }
        $acompte = intdiv($trentePourCent + 999, 1000) * 1000;
        return min($acompte, $net);
    }

    private static function arrondir(int $nombre, int $diviseur): int
    {
        return intdiv($nombre + intdiv($diviseur, 2), $diviseur);
    }
}
