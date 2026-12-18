<?php
declare(strict_types=1);

namespace Bungalows;

final class Validation
{
    /** @return list<string> */
    public static function controler(array $demande, string $jour, array $bungalow): array
    {
        $arrivee = Dates::lire((string) ($demande['arrivee'] ?? ''));
        $depart = Dates::lire((string) ($demande['depart'] ?? ''));
        if ($arrivee === null || $depart === null) {
            return ['Date invalide : utilisez une vraie date au format AAAA-MM-JJ.'];
        }
        $erreurs = [];
        if ($demande['arrivee'] < $jour) $erreurs[] = 'Arrivée dans le passé.';
        if ($demande['depart'] <= $demande['arrivee']) $erreurs[] = 'Le départ doit être après l’arrivée.';
        else if (Dates::ecartJours($demande['arrivee'], $demande['depart']) > 30) $erreurs[] = 'Séjour limité à 30 nuits.';
        $adultesBrut = (string) ($demande['adultes'] ?? '');
        $adultesValides = preg_match('/^[0-9]+$/D', $adultesBrut) === 1;
        if (!$adultesValides) $erreurs[] = 'Le nombre d’adultes doit être un entier positif ou nul.';
        $adultes = $adultesValides ? (int) $adultesBrut : 0;
        $enfantsBrut = (string) ($demande['enfants'] ?? '');
        $enfantsValides = preg_match('/^[0-9]+$/D', $enfantsBrut) === 1;
        if (!$enfantsValides) $erreurs[] = 'Le nombre d’enfants doit être un entier positif ou nul.';
        $enfants = $enfantsValides ? (int) $enfantsBrut : 0;
        if ($adultesValides && $adultes < 1) $erreurs[] = 'Il faut au moins un adulte.';
        if ($adultes + intdiv($enfants + 1, 2) > (int) $bungalow['capacite']) $erreurs[] = 'Capacité du bungalow dépassée.';
        return $erreurs;
    }
}
