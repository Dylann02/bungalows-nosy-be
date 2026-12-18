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
}