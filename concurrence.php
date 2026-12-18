<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Disponibilite;
use Bungalows\Reservation;
use PDO;
use RuntimeException;

function connexion(string $chemin): PDO
{
    $db = new PDO('sqlite:' . $chemin, null, null, [PDO::ATTR_TIMEOUT => 5]);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->exec('PRAGMA foreign_keys = ON');
    $db->exec('PRAGMA busy_timeout = 5000');
    return $db;
}

function initialiser(string $chemin): void
{
    $db = connexion($chemin);
    $db->exec(file_get_contents(__DIR__ . '/schema.sql'));
    $db->exec(file_get_contents(__DIR__ . '/seed.sql'));
}

function insertionDirecte(PDO $db): void
{
    $stmt = $db->prepare(
        'INSERT INTO reservation (
            id_bungalow, nom_client, email, arrivee, depart, adultes,
            statut, net, taxe, verse, cree_le
        ) VALUES (1, ?, ?, \'2027-04-10\', \'2027-04-11\', 1, \'CONFIRMEE\', 100000, 2000, 30000, \'2026-12-18\')'
    );
    $stmt->execute(['Test sans verrou', 'concurrence@exemple.mg']);
}

function compterReservations(PDO $db): int
{
    return (int) $db->query(
        'SELECT COUNT(*) FROM reservation
         WHERE id_bungalow = 1 AND statut = \'CONFIRMEE\'
           AND arrivee < \'2027-04-11\' AND depart > \'2027-04-10\''
    )->fetchColumn();
}

function nettoyer(string $chemin): void
{
    foreach ([$chemin, $chemin . '-journal', $chemin . '-wal', $chemin . '-shm'] as $fichier) {
        if (is_file($fichier)) {
            unlink($fichier);
        }
    }
}

$sansVerrou = tempnam(sys_get_temp_dir(), 'bungalows-sans-verrou-');
$avecVerrou = tempnam(sys_get_temp_dir(), 'bungalows-avec-verrou-');
$barriere = $avecVerrou . '.start';
$resultats = [$avecVerrou . '.result-0', $avecVerrou . '.result-1'];
$enfants = [];

try {
    initialiser($sansVerrou);
    $premiereConnexion = connexion($sansVerrou);
    $secondeConnexion = connexion($sansVerrou);
    if (
        !Disponibilite::estLibre($premiereConnexion, 1, '2027-04-10', '2027-04-11')
        || !Disponibilite::estLibre($secondeConnexion, 1, '2027-04-10', '2027-04-11')
    ) {
        throw new RuntimeException('La période choisie pour la démonstration devrait être libre.');
    }
    insertionDirecte($premiereConnexion);
    insertionDirecte($secondeConnexion);
    if (compterReservations($premiereConnexion) !== 2) {
        throw new RuntimeException('La démonstration sans verrou n’a pas produit le chevauchement attendu.');
    }
    echo "Sans transaction : deux vérifications libres suivies de deux insertions donnent deux réservations.\n";
    unset($premiereConnexion, $secondeConnexion);

    initialiser($avecVerrou);
    foreach ([0, 1] as $numero) {
        $pid = pcntl_fork();
        if ($pid === -1) {
            throw new RuntimeException('Impossible de créer les processus de démonstration.');
        }
        if ($pid === 0) {
            try {
                while (!is_file($barriere)) {
                    usleep(1000);
                }
                $db = connexion($avecVerrou);
                $demande = [
                    'id_bungalow' => 1,
                    'nom_client' => 'Test protégé ' . $numero,
                    'email' => 'protege' . $numero . '@exemple.mg',
                    'arrivee' => '2027-04-10',
                    'depart' => '2027-04-11',
                    'adultes' => 1,
                    'enfants' => 0,
                ];
                $resultat = Reservation::creer($db, $demande, '2026-12-18');
                file_put_contents($resultats[$numero], json_encode($resultat, JSON_THROW_ON_ERROR));
                exit(0);
            } catch (Throwable $erreur) {
                file_put_contents($resultats[$numero], json_encode(['exception' => $erreur->getMessage()]));
                exit(1);
            }
        }
        $enfants[] = $pid;
    }

    file_put_contents($barriere, 'go');
    $codesSortie = [];
    foreach ($enfants as $pid) {
        pcntl_waitpid($pid, $statut);
        $codesSortie[] = pcntl_wifexited($statut) ? pcntl_wexitstatus($statut) : 1;
    }
    if (in_array(1, $codesSortie, true)) {
        throw new RuntimeException('Un processus de réservation a échoué : ' . implode(', ', array_map(
            static fn (string $fichier): string => (string) file_get_contents($fichier),
            $resultats
        )));
    }

    $resultatsReservation = array_map(
        static fn (string $fichier): array => json_decode(
            (string) file_get_contents($fichier),
            true,
            512,
            JSON_THROW_ON_ERROR
        ),
        $resultats
    );
    $acceptees = count(array_filter(
        $resultatsReservation,
        static fn (array $resultat): bool => $resultat['erreurs'] === []
    ));
    $db = connexion($avecVerrou);
    $nombre = compterReservations($db);
    if ($acceptees !== 1 || $nombre !== 1) {
        throw new RuntimeException('La réservation protégée n’a pas refusé exactement la seconde demande.');
    }
    echo "Avec BEGIN IMMEDIATE : une réservation est confirmée, la seconde est refusée.\n";
} finally {
    foreach ($enfants as $pid) {
        pcntl_waitpid($pid, $statut, WNOHANG);
    }
    nettoyer($sansVerrou);
    nettoyer($avecVerrou);
    foreach ([$barriere, ...$resultats] as $fichier) {
        if (is_file($fichier)) {
            unlink($fichier);
        }
    }
}
