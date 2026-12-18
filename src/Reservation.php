<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use Throwable;

final class Reservation
{
    /**
     * Revalide la demande et crée la réservation sous verrou d'écriture SQLite.
     *
     * @param array<string, mixed> $demande
     * @return array{erreurs: list<string>, id: ?int, devis: array<string, mixed>}
     */
    public static function creer(PDO $db, array $demande, string $jour): array
    {
        $db->exec('BEGIN IMMEDIATE');
        $transactionOuverte = true;

        try {
            $devis = Devis::calculer($db, $demande, $jour);
            if ($devis['erreurs'] !== []) {
                $db->exec('ROLLBACK');
                $transactionOuverte = false;
                return ['erreurs' => $devis['erreurs'], 'id' => null, 'devis' => $devis];
            }

            $stmt = $db->prepare(
                'INSERT INTO reservation (
                    id_bungalow, nom_client, email, arrivee, depart,
                    adultes, enfants, statut, net, taxe, verse, cree_le
                ) VALUES (
                    :id_bungalow, :nom_client, :email, :arrivee, :depart,
                    :adultes, :enfants, \'CONFIRMEE\', :net, :taxe, :verse, :cree_le
                )'
            );
            $stmt->execute([
                ':id_bungalow' => (int) $demande['id_bungalow'],
                ':nom_client' => $demande['nom_client'],
                ':email' => $demande['email'],
                ':arrivee' => $demande['arrivee'],
                ':depart' => $demande['depart'],
                ':adultes' => (int) $demande['adultes'],
                ':enfants' => (int) $demande['enfants'],
                ':net' => $devis['net'],
                ':taxe' => $devis['taxe'],
                ':verse' => $devis['acompte'],
                ':cree_le' => $jour,
            ]);
            $id = (int) $db->lastInsertId();

            $db->exec('COMMIT');
            $transactionOuverte = false;

            return ['erreurs' => [], 'id' => $id, 'devis' => $devis];
        } catch (Throwable $erreur) {
            if ($transactionOuverte) {
                $db->exec('ROLLBACK');
            }
            throw $erreur;
        }
    }
}
