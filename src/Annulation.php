<?php
declare(strict_types=1);

namespace Bungalows;

final class Annulation
{
    /** R13/R14 — Pourcentage de pénalité selon les jours avant l'arrivée. */
    public static function pourcentage(string $arrivee, string $annulation): int
    {
        $jours = Dates::ecartJours($annulation, $arrivee);
        $hauteSaison = Saison::coefficient($arrivee) === 150;

        if ($jours <= 1) {
            return 100;
        }
        if ($hauteSaison) {
            if ($jours <= 3) {
                return 100;
            }
            if ($jours <= 13) {
                return 70;
            }
            if ($jours <= 27) {
                return 30;
            }
        } else {
            if ($jours <= 6) {
                return 70;
            }
            if ($jours <= 13) {
                return 30;
            }
        }
        return 0;
    }

    /** Arrondit à l'ariary le plus proche; 0,5 monte à l'entier supérieur. */
    public static function penalite(int $net, int $pourcentage): int
    {
        if ($net <= 0 || $pourcentage <= 0) {
            return 0;
        }
        if ($pourcentage >= 100) {
            return $net;
        }
        return intdiv($net * $pourcentage + 50, 100);
    }

    /** Calcule la pénalité, le remboursement et le reste dû. */
    public static function calculer(int $net, int $verse, string $arrivee, string $annulation): array
    {
        $pourcentage = self::pourcentage($arrivee, $annulation);
        $penalite = self::penalite($net, $pourcentage);

        return [
            'pourcentage' => $pourcentage,
            'penalite' => $penalite,
            'remboursement' => max(0, $verse - $penalite),
            'reste_dû' => max(0, $penalite - $verse),
        ];
    }
}
