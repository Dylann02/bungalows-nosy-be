# Notes du binôme

**Binôme :** RAKOTOARVIONY Dylan Tiavina (A, ETU003952) et RANAIVOSOA Owan (B, ETU004277)
**Groupe / classe :**

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | R1, R3, R4 : validation de la demande | R2 : disponibilité |
| 2 | R5 à R7 : saisons, week-end, séjour minimal | R8 à R12 : remises, taxe, acompte |
| 3 | | |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

| Classe | Rôle |
|---|---|
| `Base` | Ouvre la base SQLite avec les données de démonstration |
| `Dates` | Vérifie les dates, calcule les écarts et génère les nuits |
| `Demande` | Valide les dates R1, la capacité R3, le séjour R4 et la durée minimale R7 |
| `Saison` | Retourne le coefficient saisonnier d’une nuit selon R5 |
| `Tarification` | Calcule le prix d’une nuit selon la saison et le jour de semaine (R6) |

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


## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. 
2. 

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
