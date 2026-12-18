<?php
declare(strict_types=1);

namespace Bungalows;

final class Acompte
{
    private const POURCENTAGE = 30;
    private const DIVISEUR_ARRONDI_MILLIER = 100000;
    private const MILLIER = 1000;
    private const DELAI_MINIMUM_JOURS = 7;

    /** R12 — 30 % du net arrondis au millier supérieur, ou le net si l'arrivée est proche. */
    public static function calculer(int $net, string $arrivee, string $jour): int
    {
        if ($net <= 0) {
            return 0;
        }

        if (Dates::ecartJours($jour, $arrivee) < self::DELAI_MINIMUM_JOURS) {
            return $net;
        }

        $milliers = intdiv(
            $net * self::POURCENTAGE + self::DIVISEUR_ARRONDI_MILLIER - 1,
            self::DIVISEUR_ARRONDI_MILLIER
        );

        return min($net, $milliers * self::MILLIER);
    }
}
