<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Acompte;
use Bungalows\Demande;
use Bungalows\Disponibilite;
use Bungalows\Dates;
use Bungalows\Fidelite;
use Bungalows\Remise;
use Bungalows\Tarification;
use Bungalows\TaxeSejour;
use Bungalows\Annulation;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn () => page());

Flight::route('POST /devis', function (): void {
    $demande = demande();
    $jour = jourDuFormulaire();
    $validation = Demande::validerDates($demande, $jour);
    $erreurs = $validation['erreurs'];
    $db = Base::ouvrir();
    $bungalow = null;

    // Les contrôles après R1 ne s'exécutent que si les dates sont valides.
    if ($erreurs === []) {
        $stmt = $db->prepare('SELECT * FROM bungalow WHERE id = ?');
        $stmt->execute([$demande['id_bungalow']]);
        $bungalow = $stmt->fetch();
        if ($bungalow === false) {
            $erreurs[] = 'Bungalow inconnu';
        }
    }

    if ($erreurs === []) {
        if ($bungalow !== false) {
            $erreurCapacite = Demande::validerCapacite($demande, $bungalow);
            if ($erreurCapacite !== null) {
                $erreurs[] = $erreurCapacite;
            }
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

        if (!Disponibilite::estLibre(
            $db,
            $demande['id_bungalow'],
            $demande['arrivee'],
            $demande['depart']
        )) {
            $erreurs[] = 'Bungalow indisponible : une réservation confirmée ou une fermeture occupe au moins une nuit de la période';
        }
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

    // R8 : remise de longue durée sur le sous-total des nuits.
    $nuits = (int) $validation['nuits'];
    $pourcentageLongueDuree = Remise::pourcentageLongueDuree($nuits);

    // R9 : remise de fidélité, calculée seulement si aucune nuit du séjour
    // n'est de haute saison ; le nombre de séjours terminés du client se
    // compte en base à partir de son courriel et de la date du jour.
    $sejoursTermines = 0;
    $pourcentageFidelite = 0;
    if ($erreurs === []) {
        $sejoursTermines = Fidelite::sejoursTermines($db, $demande['email'], $jour);
        if (Fidelite::applicable($listeNuits)) {
            $pourcentageFidelite = Fidelite::pourcentage($sejoursTermines);
        }
    }

    // R10 : une seule remise, la plus forte (égalité : longue durée).
    $retenue = Remise::retenue($pourcentageLongueDuree, $pourcentageFidelite);
    $montantRemise = Remise::montant($sousTotal, $retenue['pourcentage']);
    $net = $sousTotal - $montantRemise;
    $taxe = $erreurs === []
        ? TaxeSejour::calculer($demande['adultes'], $nuits)
        : 0;
    $total = $net + $taxe;
    $acompte = $erreurs === []
        ? Acompte::calculer($net, $demande['arrivee'], $jour)
        : 0;

    $resultat = [
        'erreurs' => $erreurs,
        'lignes' => $erreurs === []
            ? [
                ['Demande', 'acceptable'],
                ['Durée', $nuits . ' nuit(s)'],
                ['Sous-total des nuits', $sousTotal],
                ['Séjours terminés du client', (string) $sejoursTermines],
                ['Remise', $retenue['pourcentage'] > 0 ? "{$retenue['type']} {$retenue['pourcentage']} %" : 'aucune'],
                ['Montant de la remise', $montantRemise],
                ['Net', $net],
                ['Taxe de séjour (à payer sur place)', $taxe],
                ['Total', $total],
                ['Acompte à verser en ligne', $acompte],
            ]
            : [],
        'detail' => $detail,
        'reservable' => $erreurs === [],
    ];

    page(['saisie' => $demande, 'jour' => $jour, 'resultat' => $resultat]);
});

Flight::route('POST /annuler/@id', function (string $id): void {
    $db = Base::ouvrir();
    $jour = jourDuFormulaire();
    $erreurs = [];

    if (Dates::lire($jour) === null) {
        $erreurs[] = 'Date d’annulation invalide';
    }

    $stmt = $db->prepare('SELECT * FROM reservation WHERE id = ?');
    $stmt->execute([(int) $id]);
    $reservation = $stmt->fetch();

    if ($reservation === false) {
        $erreurs[] = 'Réservation inconnue';
    } elseif ($reservation['statut'] === 'ANNULEE') {
        $erreurs[] = 'Réservation déjà annulée';
    } elseif ($erreurs === [] && $jour >= $reservation['depart']) {
        $erreurs[] = 'Annulation refusée : le séjour est terminé';
    }

    if ($erreurs === []) {
        $calcul = Annulation::calculer(
            (int) $reservation['net'],
            (int) $reservation['verse'],
            $reservation['arrivee'],
            $jour
        );

        $stmt = $db->prepare(
            'UPDATE reservation
             SET statut = \'ANNULEE\', penalite = ?, remboursement = ?, annulee_le = ?
             WHERE id = ? AND statut = \'CONFIRMEE\''
        );
        $stmt->execute([
            $calcul['penalite'],
            $calcul['remboursement'],
            $jour,
            (int) $id,
        ]);

        page([
            'jour' => $jour,
            'message' => [
                'type' => 'ok',
                'texte' => 'Réservation annulée : pénalité '
                    . $calcul['pourcentage'] . ' % ('
                    . $calcul['penalite'] . ' Ar), remboursement '
                    . $calcul['remboursement'] . ' Ar, reste dû '
                    . $calcul['reste_dû'] . ' Ar.',
            ],
        ]);
        return;
    }

    page([
        'jour' => $jour,
        'message' => ['type' => 'erreur', 'texte' => implode(' ; ', $erreurs)],
    ]);
});

// À AJOUTER PLUS TARD :
//   POST /reserver       enregistre la réservation

Flight::start();
