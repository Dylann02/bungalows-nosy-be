<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Devis;
use Bungalows\Reservation;
use Bungalows\Annulation;
use Bungalows\Dates;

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
    $db = Base::ouvrir();
    $resultat = Devis::calculer($db, $demande, $jour);
    page(['saisie' => $demande, 'jour' => $jour, 'resultat' => $resultat]);
});

Flight::route('POST /reserver', function (): void {
    $demande = demande();
    $jour = jourDuFormulaire();
    $db = Base::ouvrir();
    $reservation = Reservation::creer($db, $demande, $jour);

    if ($reservation['erreurs'] !== []) {
        page([
            'saisie' => $demande,
            'jour' => $jour,
            'resultat' => $reservation['devis'],
        ]);
        return;
    }

    page([
        'jour' => $jour,
        'message' => [
            'type' => 'ok',
            'texte' => 'Réservation confirmée. Acompte reçu : '
                . $reservation['devis']['acompte'] . ' Ar.',
        ],
    ]);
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

Flight::start();
