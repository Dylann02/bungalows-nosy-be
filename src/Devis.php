<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Devis
{
    /**
     * @param array<string, mixed> $demande
     * @return array{
     *   erreurs: list<string>,
     *   lignes: list<array{string, string|int}>,
     *   detail: list<array{string, int}>,
     *   reservable: bool,
     *   net: int,
     *   taxe: int,
     *   acompte: int
     * }
     */
    public static function calculer(PDO $db, array $demande, string $jour): array
    {
        $validation = Demande::validerDates($demande, $jour);
        $erreurs = $validation['erreurs'];
        if (Dates::lire($jour) === null) {
            $erreurs[] = 'Date du jour invalide';
        }

        $bungalow = null;
        if ($erreurs === []) {
            $stmt = $db->prepare('SELECT * FROM bungalow WHERE id = ?');
            $stmt->execute([(int) $demande['id_bungalow']]);
            $bungalow = $stmt->fetch();
            if ($bungalow === false) {
                $erreurs[] = 'Bungalow inconnu';
            }
        }

        if ($erreurs === []) {
            $erreurCapacite = Demande::validerCapacite($demande, $bungalow);
            if ($erreurCapacite !== null) {
                $erreurs[] = $erreurCapacite;
            }
            foreach (Demande::validerSejour($demande, $validation) as $erreurSejour) {
                $erreurs[] = $erreurSejour;
            }
        }

        if ($erreurs === []) {
            $erreurSejourMinimal = Demande::validerSejourMinimal(
                $demande['arrivee'],
                $demande['depart']
            );
            if ($erreurSejourMinimal !== null) {
                $erreurs[] = $erreurSejourMinimal;
            }
        }

        if (
            $erreurs === []
            && !Disponibilite::estLibre(
                $db,
                (int) $demande['id_bungalow'],
                $demande['arrivee'],
                $demande['depart']
            )
        ) {
            $erreurs[] = 'Bungalow indisponible : une réservation confirmée ou une fermeture occupe au moins une nuit de la période';
        }

        $detail = [];
        $sousTotal = 0;
        $listeNuits = [];
        if ($erreurs === [] && is_array($bungalow)) {
            $listeNuits = Dates::nuits($demande['arrivee'], $demande['depart']);
            foreach ($listeNuits as $nuit) {
                $prix = Tarification::prixNuit($nuit, (int) $bungalow['prix_base']);
                $detail[] = [$nuit, $prix];
                $sousTotal += $prix;
            }
        }

        $nuits = (int) $validation['nuits'];
        $pourcentageLongueDuree = Remise::pourcentageLongueDuree($nuits);
        $sejoursTermines = 0;
        $pourcentageFidelite = 0;
        if ($erreurs === []) {
            $sejoursTermines = Fidelite::sejoursTermines(
                $db,
                (string) $demande['email'],
                $jour
            );
            if (Fidelite::applicable($listeNuits)) {
                $pourcentageFidelite = Fidelite::pourcentage($sejoursTermines);
            }
        }

        $retenue = Remise::retenue($pourcentageLongueDuree, $pourcentageFidelite);
        $montantRemise = Remise::montant($sousTotal, $retenue['pourcentage']);
        $net = $sousTotal - $montantRemise;
        $taxe = $erreurs === []
            ? TaxeSejour::calculer((int) $demande['adultes'], $nuits)
            : 0;
        $total = $net + $taxe;
        $acompte = $erreurs === []
            ? Acompte::calculer($net, $demande['arrivee'], $jour)
            : 0;

        return [
            'erreurs' => $erreurs,
            'lignes' => $erreurs === []
                ? [
                    ['Demande', 'acceptable'],
                    ['Durée', $nuits . ' nuit(s)'],
                    ['Sous-total des nuits', $sousTotal],
                    ['Séjours terminés du client', (string) $sejoursTermines],
                    ['Remise', $retenue['pourcentage'] > 0
                        ? "{$retenue['type']} {$retenue['pourcentage']} %"
                        : 'aucune'],
                    ['Montant de la remise', $montantRemise],
                    ['Net', $net],
                    ['Taxe de séjour (à payer sur place)', $taxe],
                    ['Total', $total],
                    ['Acompte à verser en ligne', $acompte],
                ]
                : [],
            'detail' => $detail,
            'reservable' => $erreurs === [],
            'net' => $net,
            'taxe' => $taxe,
            'acompte' => $acompte,
        ];
    }
}
