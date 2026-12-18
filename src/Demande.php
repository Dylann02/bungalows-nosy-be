<?php
declare(strict_types=1);

namespace Bungalows;

final class Demande
{
    /** @return array<string, mixed> */
    public static function validerDates(array $demande, string $jour): array
    {
        $erreurs = [];
        $arrivee = (string) ($demande['arrivee'] ?? '');
        $depart = (string) ($demande['depart'] ?? '');

        $dateArrivee = Dates::lire($arrivee);
        $dateDepart = Dates::lire($depart);

        if ($dateArrivee === null || $dateDepart === null) {
            return ['erreurs' => ['Date invalide'], 'nuits' => 0];
        }

        if ($arrivee < $jour) {
            $erreurs[] = 'Arrivée dans le passé';
        }
        if ($depart <= $arrivee) {
            $erreurs[] = 'Départ pas après l’arrivée';
        }

        $nuits = $depart > $arrivee ? Dates::ecartJours($arrivee, $depart) : 0;
        return ['erreurs' => $erreurs, 'nuits' => $nuits];
    }

    /** @param array<string, mixed> $bungalow */
    public static function validerCapacite(array $demande, array $bungalow): ?string
    {
        $adultes = (int) ($demande['adultes'] ?? 0);
        $enfants = (int) ($demande['enfants'] ?? 0);
        $placesEnfants = intdiv($enfants + 1, 2);
        $placesOccupees = $adultes + $placesEnfants;
        $capacite = (int) $bungalow['capacite'];

        if ($placesOccupees > $capacite) {
            return "Capacité ({$adultes} + {$placesEnfants} = {$placesOccupees} places pour {$capacite})";
        }

        return null;
    }

    /** @return array<int, string> */
    public static function validerSejour(array $demande, array $validationDates): array
    {
        $erreurs = [];
        $adultes = (int) ($demande['adultes'] ?? 0);

        if ($adultes < 1) {
            $erreurs[] = 'Au moins un adulte';
        }
        if (((int) $validationDates['nuits']) > 30) {
            $erreurs[] = 'Plus de 30 nuits';
        }

        return $erreurs;
    }

    public static function validerSejourMinimal(string $arrivee, string $depart): ?string
    {
        $nuitsNoel = false;
        $nuitHauteSaison = false;
        $nuits = Dates::nuits($arrivee, $depart);

        foreach ($nuits as $nuit) {
            $jourMois = substr($nuit, 5);
            if ($jourMois >= '12-24' || $jourMois <= '01-01') {
                $nuitsNoel = true;
            }
            if (Saison::coefficient($nuit) === 150) {
                $nuitHauteSaison = true;
            }
        }

        if ($nuitsNoel && count($nuits) < 5) {
            return 'Séjour minimum de 5 nuits entre le 24 décembre et le 1er janvier';
        }
        if (!$nuitsNoel && $nuitHauteSaison && count($nuits) < 3) {
            return 'Séjour minimum de 3 nuits en haute saison';
        }

        return null;
    }
}