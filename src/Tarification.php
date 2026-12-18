<?php
declare(strict_types=1);

namespace Bungalows;

use InvalidArgumentException;

final class Tarification
{
    public static function prixNuit(string $date, int $prixBase): int
    {
        $jour = Dates::lire($date);
        if ($jour === null) {
            throw new InvalidArgumentException('Date invalide');
        }
        if ($prixBase <= 0) {
            throw new InvalidArgumentException('Le prix de base doit être positif');
        }

        $coefficientWeekEnd = in_array((int) $jour->format('N'), [5, 6], true) ? 120 : 100;
        $numerateur = $prixBase * Saison::coefficient($date) * $coefficientWeekEnd;

        return intdiv($numerateur + 5000, 10000);
    }
}
