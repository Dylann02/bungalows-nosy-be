<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/**
 * Disponibilité d'un bungalow sur une période (R2).
 *
 * Un séjour occupe les nuits de l'arrivée (incluse) au départ (exclu).
 * Deux séjours se chevauchent dès qu'ils ont au moins une nuit en commun :
 * pour des périodes [a1, d1) et [a2, d2), il y a chevauchement si et
 * seulement si a1 < d2 ET d1 > a2 (comparaisons strictes, car un départ
 * le jour J et une arrivée le jour J ne partagent aucune nuit).
 * Les fermetures bloquent avec les mêmes bornes que les réservations.
 */
final class Disponibilite
{
    /**
     * Nombre de conflits pour le bungalow sur la période demandée :
     * réservations CONFIRMEE chevauchantes + périodes de fermeture chevauchantes.
     * Une seule requête SQL, avec des paramètres liés.
     *
     * $ignorer permet d'exclure une réservation précise (utile plus tard
     * pour modifier un séjour existant sans le compter contre lui-même).
     */
    public static function compterConflits(
        PDO $db,
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $ignorer = null
    ): int {
        $reservations = 'SELECT id FROM reservation
                           WHERE id_bungalow = :bungalow
                             AND statut = \'CONFIRMEE\'
                             AND arrivee < :depart
                             AND depart > :arrivee';
        $params = [
            ':bungalow' => $idBungalow,
            ':arrivee' => $arrivee,
            ':depart' => $depart,
        ];
        if ($ignorer !== null) {
            $reservations .= ' AND id <> :ignorer';
            $params[':ignorer'] = $ignorer;
        }

        $sql = 'SELECT COUNT(*) FROM ('
            . $reservations
            . ' UNION ALL '
            . 'SELECT id FROM fermeture
                WHERE id_bungalow = :bungalow
                  AND debut < :depart
                  AND fin > :arrivee'
            . ')';

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    /** Vrai si aucune nuit de la période n'est occupée (réservation ou fermeture). */
    public static function estLibre(
        PDO $db,
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $ignorer = null
    ): bool {
        return self::compterConflits($db, $idBungalow, $arrivee, $depart, $ignorer) === 0;
    }
}
