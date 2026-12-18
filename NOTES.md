# Notes du binôme

**Binôme :** RAKOTOARVIONY Dylan Tiavina (A, ETU003952) et RANAIVOSOA Owan (B, ETU004277)
**Groupe / classe :**B/Salle 5

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | R1, R3, R4 : validation de la demande | R2 : disponibilité |
| 2 | R5 à R7 : saisons, week-end, séjour minimal (fait) | R8 à R12 : remises, taxe, acompte (R8 à R12 faits) |
| 3 | Annulation (R13, R14) | Réservation sûre (R15) |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

| Classe | Rôle |
|---|---|
| `Base` | Ouvre la base SQLite avec les données de démonstration |
| `Dates` | Vérifie les dates, calcule les écarts et génère les nuits |
| `Demande` | Valide les dates R1, la capacité R3, le séjour R4 et la durée minimale R7 |
| `Saison` | Retourne le coefficient saisonnier d’une nuit selon R5 |
| `Tarification` | Calcule le prix d’une nuit selon la saison et le jour de semaine (R6) |
| `Remise` | Calcule les remises de longue durée (R8), choisit la meilleure sans cumul avec priorité à la longue durée en cas d’égalité (R10), et calcule le montant entier de la remise |
| `Fidelite` | Compte les séjours terminés par courriel (R9), calcule le taux de fidélité et vérifie l’exclusion en haute saison |
| `TaxeSejour` | Calcule la taxe de séjour non remisée : 2 000 Ar par adulte pour les sept premières nuits au plus (R11) |
| `Acompte` | Calcule l’acompte en ligne à partir du net remisé, avec arrondi au millier supérieur et paiement intégral si l’arrivée est à moins de sept jours (R12) |
| `Devis` | Centralise les contrôles et le calcul du devis, partagé par la route de devis et l’enregistrement de réservation |
| `Reservation` | Revalide le devis, vérifie la disponibilité et insère la réservation dans une transaction SQLite `BEGIN IMMEDIATE` (R15) |
| `Annulation` | Calcule la pénalité d’annulation selon les paliers de jours, les seuils doublés en haute saison et les montants remboursés ou restant dus (R13/R14) |

## Chevauchement de deux séjours (tableau rempli à la main avant de coder)

Un séjour occupe les nuits de l'arrivée (incluse) au départ (exclu) : segment `[arrivée, départ)`.

| Période 1 | Période 2 | Chevauchement ? |
|---|---|---|
| 10 → 14 janvier | 14 → 16 janvier | Non : le 14 est le jour de départ du séjour 1 et la première nuit du séjour 2, aucune nuit commune |
| 10 → 14 janvier | 13 → 15 janvier | Oui : la nuit du 13 est commune |
| 10 → 20 janvier | 12 → 13 janvier | Oui : second séjour entièrement contenu dans le premier |
| 10 → 12 janvier | 10 → 12 janvier | Oui : séjours identiques, les deux nuits sont communes |

**Question 1.** Pour des périodes `[a1, d1)` et `[a2, d2)`, il y a chevauchement si et seulement si `a1 < d2 ET d1 > a2` : deux comparaisons strictes suffisent. Sur une droite, le segment 1 commence strictement avant la fin du segment 2 et finit strictement après son début. Les bornes doivent être strictes : avec `<=`, un départ le jour J et une arrivée le jour J seraient comptés à tort comme un chevauchement alors qu'ils ne partagent aucune nuit. C'est la condition écrite dans `Disponibilite::compterConflits()` (`arrivee < :depart AND depart > :arrivee`, idem `fermeture.debut` / `fermeture.fin`).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
|  | R1 | `2027-02-30` | Rejeter comme date invalide | Requête POST avec `curl` |
|  | R1 | Arrivée le jour même | Autoriser | Requête POST |
|  | R1 | Départ égal à l’arrivée | Rejeter | Requête POST |
|  | R1 | Départ avant l’arrivée | Rejeter | Requête POST |
|  | R1 | Arrivée dans le passé | Rejeter | Requête POST |
|  | R3 | Ylang 2 adultes + 1 enfant | Rejeter : 3 places pour 2 | Requête POST |
|  | R3 | Vanille 2 adultes + 4 enfants | Autoriser : 4 places pour 4 | Requête POST |
| | R3 | Vanille 2 adultes + 5 enfants | Rejeter : 5 places pour 4 | Requête POST |
|  | R4 | 0 adulte | Rejeter : au moins un adulte | Requête POST |
| | R4 | 31 nuits | Rejeter : plus de 30 nuits | Requête POST |
| | R4 | Exactement 30 nuits | Autoriser | Requête POST |
| | R5 | 5 janvier / 6 janvier | 150 % / 100 % | Test PHP de `Saison::coefficient()` |
| | R5 | 30 avril / 1er mai | 100 % / 120 % | Test PHP de `Saison::coefficient()` |
| | R5 | 14 juillet / 15 juillet | 120 % / 150 % | Test PHP de `Saison::coefficient()` |
| | R5 | 15 septembre / 16 septembre | 150 % / 120 % | Test PHP de `Saison::coefficient()` |
| | R5 | 30 novembre / 1er décembre | 120 % / 100 % | Test PHP de `Saison::coefficient()` |
| | R5 | 14 décembre / 15 décembre | 100 % / 150 % | Test PHP de `Saison::coefficient()` |
| | R6 | Vanille, jeudi 4 février 2027 | 180 000 Ar | Requête POST et détail nuit par nuit |
| | R6 | Vanille, vendredi 5 février 2027 | 216 000 Ar | Requête POST et détail nuit par nuit |
| | R6 | Vanille, vendredi 16 juillet 2027 | 324 000 Ar | Requête POST et détail nuit par nuit |
| | R7 | Vanille, 24 → 27 décembre 2027 | Refuser : 3 nuits, minimum 5 | Requête POST |
| | R7 | Vanille, 14 → 16 juillet 2027 | Refuser : 2 nuits, minimum 3 | Requête POST |
| | R7 | Vanille, 20 → 23 décembre 2027 | Accepter : 3 nuits, minimum 3 en haute saison | Requête POST |
| | R2 | Arrivée le jour du départ d'un séjour existant (Ylang, 16 → 18 janvier 2027) | Accepter : aucune nuit commune | Requête POST avec `curl` |
|  | R2 | Départ le jour de l'arrivée d'un séjour existant (Ylang, 8 → 10 janvier 2027 : départ le jour où Rakoto Andrianina arrive) | Accepter : aucune nuit commune (ses nuits s'arrêtent au 9, Rakoto commence au 10) | Requête POST avec `curl` |
|  | R2 | Une seule nuit en commun (Ylang, 13 → 15 janvier 2027, nuit du 13) | Refuser : chevauchement | Requête POST avec `curl` |
| | R2 | Départ le jour du début d'une fermeture (Vanille, 27 février → 1er mars 2027) | Accepter : la fermeture commence au soir du 1er mars | Requête POST avec `curl` |
| | R2 | Arrivée le jour de la fin d'une fermeture (Vanille, 8 → 10 mars 2027) | Accepter : `fin` est le premier jour de réouverture | Requête POST avec `curl` |
|  | R2 | Séjour couvrant toute la fermeture (Vanille, 1er → 8 mars 2027) | Refuser : la fermeture bloque comme une réservation | Requête POST avec `curl` |
| | R2 | Numéro de bungalow inexistant (id 9) | Refuser : « Bungalow inconnu » | Requête POST avec `curl` |
|  | R2 | Disponibilité calculée en ignorant une réservation précise | Prévu par le paramètre `ignorer` de `Disponibilite::estLibre()` (utile pour modifier un séjour) | Script `php -r` : séjour de Rakoto ignoré → libre |
|  | R8 | 6 nuits exactement | Aucune remise : le palier démarre à 7 nuits | Test PHP de `Remise::pourcentageLongueDuree()` et requête POST |
|  | R8 | 7 nuits exactement (Vanille, 8 → 15 février 2027) | Remise de longue durée 10 % : 133 200 Ar sur un sous-total de 1 332 000 Ar, net 1 198 800 Ar | Requête POST avec `curl`, lignes « Remise », « Montant de la remise » et « Net » du devis |
|  | R8 | 13 nuits | Toujours 10 % : le palier 15 % démarre à 14 nuits | Test PHP de `Remise::pourcentageLongueDuree()` |
|  | R8 | 14 nuits exactement (Baobab, 1er → 15 mars 2027) | Remise de longue durée 15 % : 555 000 Ar sur un sous-total de 3 700 000 Ar, net 3 145 000 Ar | Requête POST avec `curl`, lignes du devis |
|  | R8 | Arrondi du montant de remise (0,5 vers le haut) | Calcul en entiers : `intdiv(sous_total × pourcentage + 50, 100)`, aucun float | Test PHP de `Remise::montant()` |
|  | R9 | Un seul séjour terminé | Aucune remise de fidélité | Test PHP de `Fidelite::pourcentage()` |
|  | R9 | Deux séjours terminés | Remise de fidélité 5 % | Test PHP de `Fidelite::pourcentage()` |
|  | R9 | Cinq séjours terminés | Remise de fidélité 8 % | Cas D avec `faly@exemple.mg` |
|  | R9 | Séjour futur ou réservation annulée | Ne compte pas dans les séjours terminés | Test PHP avec SQLite en mémoire |
|  | R9 | Courriel en majuscules avec espaces périphériques | Identifie le même client | Test PHP avec SQLite en mémoire |
|  | R9 | Au moins une nuit de haute saison (Vanille, 13 → 18 juillet) | Aucune remise de fidélité, même avec 5 séjours terminés | Cas E ; test PHP de `Fidelite::applicable()` |
|  | R10 | Cas C : remise longue durée 10 % et fidélité 8 % | Retenir uniquement la remise longue durée à 10 %, sans additionner les pourcentages | Requête POST et test PHP de `Remise::retenue()` |
|  | R10 | Cas D : fidélité 8 % et aucune remise longue durée | Retenir uniquement la remise fidélité à 8 % | Requête POST et test PHP de `Remise::retenue()` |
|  | R10 | Pourcentages égaux | Retenir la remise de longue durée | Test PHP de `Remise::retenue(10, 10)` |
|  | R11 | 3 adultes sur 5 nuits | Taxe de 30 000 Ar ; les enfants ne sont pas comptés | Cas D, devis POST |
|  | R11 | 2 adultes sur 14 nuits | Taxe plafonnée à 28 000 Ar pour les sept premières nuits | Cas F, devis POST |
|  | R11 | Enfants présents avec 2 adultes sur 6 nuits | Taxe de 24 000 Ar, sans supplément pour les enfants | Cas H, calcul PHP |
|  | R11 | Taxe ajoutée après remise | Le net remisé ne réduit pas la taxe ; total = net + taxe | Cas B, devis POST |
|  | R12 | Arrivée dans moins de 7 jours (date du jour 26 février, arrivée 1er mars) | Acompte égal au net entier | Cas G, devis POST |
|  | R12 | Arrivée exactement dans 7 jours | Acompte limité à 30 % du net, arrondi au millier supérieur | Test PHP de `Acompte::calculer()` |
|  | R12 | 30 % du net ne tombe pas sur un millier | Arrondir au millier d’ariary supérieur | Cas B : 359 640 Ar deviennent 360 000 Ar |
|  | R12 | Arrondi calculé supérieur au net | Plafonner l’acompte au net | Test PHP avec un net inférieur à 1 000 Ar |
|  | R13/R14 | Annulation hors haute saison 14 jours avant | Pénalité 0 %, remboursement intégral | Cas Rakoto du 27 décembre 2026 |
|  | R13/R14 | Annulation hors haute saison 7 jours avant | Pénalité 30 %, arrondie à l’ariary | Cas Rakoto du 3 janvier 2027 |
|  | R13/R14 | Annulation hors haute saison 5 jours avant | Pénalité 70 %, reste dû calculé | Cas Rakoto du 5 janvier 2027 |
|  | R13/R14 | Arrivée en haute saison 28 jours avant | Pénalité 0 % | Cas Vanille du 13 juillet 2027 |
|  | R13/R14 | Arrivée en haute saison 13 jours avant | Pénalité 70 %, remboursement nul | Cas Vanille du 28 juillet 2027 |
|  | R13/R14 | Arrivée en haute saison 3 jours avant | Pénalité 100 % | Cas Vanille du 7 août 2027 |
|  | R13/R14 | Réservation inconnue, déjà annulée ou séjour terminé | Refuser sans modifier la ligne | Route `POST /annuler/@id` |
|  | R15 | Deux demandes simultanées pour les mêmes nuits | Une seule réservation est confirmée ; la seconde est refusée après le verrou | `php concurrence.php` avec deux processus et deux connexions SQLite |
|  | R15 | Réservation répétée après une première confirmation | Refuser car le bungalow est occupé | Deux appels successifs à `Reservation::creer()` |
|  | R15 | Demande invalide ou insertion en erreur pendant la transaction | Annuler la transaction sans réservation partielle ni verrou restant | Test PHP : vérifier `PDO::inTransaction()` et le nombre de lignes |


## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| 14 ou plus / 28 ou plus | 0 % | 0 % |
| 7 à 13 / 14 à 27 | 30 % | 30 % |
| 2 à 6 / 4 à 13 | 70 % | 70 % |
| 0 à 1 / 0 à 3, ou arrivée dépassée | 100 % | 100 % |
| | | |

## Réponses aux questions

1. Voir « Chevauchement de deux séjours » : `a1 < d2 ET d1 > a2`, comparaisons strictes, périodes vues comme `[arrivée, départ)`.

2. Une arrivée le jour du départ d'un client précédent doit être acceptée car le bungalow est libre le soir même : le client qui part libère la chambre le matin, le ménage se fait dans la journée et le nouveau client s'installe l'après-midi. Exemple de la vie réelle : dans un hôtel, le petit-déjeuner du samedi matin se termine, la chambre est nettoyée, et un nouveau client arrive le samedi soir — le même jour calendaire héberge la fin d'un séjour et le début du suivant. Refuser cette arrivée ferait perdre une nuit de revenu pour rien.

3. Dans l’exemple C, la remise de fidélité est applicable mais elle n’est pas cumulée avec la remise de longue durée : cette dernière est plus forte (10 % contre 8 %), donc seule elle est retenue (R10). Dans l’exemple E, la fidélité serait de 8 % au vu des séjours terminés de Faly, mais au moins une nuit est en haute saison ; R9 rend donc cette remise non applicable avant même la comparaison avec une autre remise.

4. La taxe est plafonnée aux sept premières nuits : 2 adultes × 7 nuits × 2 000 Ar = 28 000 Ar. Elle n’est pas due sur les nuits suivantes, et seuls les adultes sont comptés.

5. *(niveau 3, à compléter)*

6. *(niveau 3, à compléter)*

7. *(niveau 3, à compléter)*

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
