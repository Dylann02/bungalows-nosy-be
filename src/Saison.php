<?php
declare(strict_types=1);

namespace Bungalows;

use InvalidArgumentException;

final class Saison
{
    public static function coefficient(string $date): int
    {
        if (Dates::lire($date) === null) {
            throw new InvalidArgumentException('Date invalide');
        }

        $jourMois = substr($date, 5);

        if (
            ($jourMois >= '07-15' && $jourMois <= '09-15')
            || $jourMois >= '12-15'
            || $jourMois <= '01-05'
        ) {
            return 150;
        }

        if (
            ($jourMois >= '05-01' && $jourMois <= '07-14')
            || ($jourMois >= '09-16' && $jourMois <= '11-30')
        ) {
            return 120;
        }

        return 100;
    }
}
