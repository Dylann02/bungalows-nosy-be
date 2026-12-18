<?php
declare(strict_types=1);

namespace Bungalows;

/**
 * Remises du devis (R8 à R10).
 * Les montants restent des entiers en ariary : pas de float.
 */
final class Remise
{
    /**
     * R8 — Remise de longue durée sur le total des nuits :
     * 10 % à partir de 7 nuits, 15 % à partir de 14 nuits, 0 sinon.
     */
    public static function pourcentageLongueDuree(int $nuits): int
    {
        if ($nuits >= 14) {
            return 15;
        }
        if ($nuits >= 7) {
            return 10;
        }
        return 0;
    }

    /**
     * R10 — Montant d'une remise en ariary : sous-total × pourcentage / 100,
     * arrondi à l'ariary le plus proche (0,5 vers le haut), en entiers :
     * intdiv(sous_total * pourcentage + 50, 100).
     */
    public static function montant(int $sousTotal, int $pourcentage): int
    {
        if ($sousTotal <= 0 || $pourcentage <= 0) {
            return 0;
        }
        return intdiv($sousTotal * $pourcentage + 50, 100);
    }
}
