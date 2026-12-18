<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/**
 * Fidélité du client (R9).
 * Un séjour terminé est une réservation CONFIRMEE dont le départ est à la
 * date du jour ou avant ; seuls ces séjours comptent, ni les annulées,
 * ni les séjours à venir. Le courriel identifie le client (majuscules et
 * espaces autour ignorés).
 */
final class Fidelite
{
    /**
     * Nombre de séjours terminés du client à la date $jour,
     * en une seule requête SQL avec paramètres liés.
     */
    public static function sejoursTermines(PDO $db, string $email, string $jour): int
    {
        $stmt = $db->prepare(
            'SELECT COUNT(*) FROM reservation
              WHERE statut = \'CONFIRMEE\'
                AND depart <= :jour
                AND lower(ltrim(rtrim(email))) = lower(ltrim(rtrim(:email)))'
        );
        $stmt->execute([':jour' => $jour, ':email' => $email]);
        return (int) $stmt->fetchColumn();
    }

    /** R9 — 8 % à partir de 5 séjours terminés, 5 % à partir de 2, sinon 0. */
    public static function pourcentage(int $sejoursTermines): int
    {
        if ($sejoursTermines >= 5) {
            return 8;
        }
        if ($sejoursTermines >= 2) {
            return 5;
        }
        return 0;
    }

    /**
     * R9 — La remise de fidélité ne s'applique pas si au moins une nuit
     * du séjour demandé est de haute saison (coefficient 150).
     *
     * @param list<string> $nuits
     */
    public static function applicable(array $nuits): bool
    {
        foreach ($nuits as $nuit) {
            if (Saison::coefficient($nuit) === 150) {
                return false;
            }
        }
        return true;
    }
}
