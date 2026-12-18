<?php
declare(strict_types=1);

namespace Bungalows;

final class TaxeSejour
{
    private const AR_PAR_ADULTE_PAR_NUIT = 2000;
    private const NUITS_TAXEES_MAX = 7;

    /** R11 — 2 000 Ar par adulte pour les sept premières nuits au plus. */
    public static function calculer(int $adultes, int $nuits): int
    {
        return $adultes * min($nuits, self::NUITS_TAXEES_MAX) * self::AR_PAR_ADULTE_PAR_NUIT;
    }
}
