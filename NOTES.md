# Notes du binôme

**Binôme :** RAKOTOARIVONY Dylan Tiavina (A, ETU003952) et RANAIVOSOA Owan (B, ETU004277)
**Groupe / classe :**

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | R1, R3, R4 : validation de la demande (R1 fait) | R2 : disponibilité (fait) |
| 2 | | |
| 3 | | |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

| Classe | Rôle |
|---|---|
| `Base` | Ouvre la base SQLite avec les données de démonstration |
| `Dates` | Vérifie les dates, calcule les écarts et génère les nuits |
| `Demande` | Valide les dates et les règles R1 |
| `Disponibilite` | Compte, en une requête SQL unique, les réservations `CONFIRMEE` et fermetures chevauchant la période demandée (R2) ; sait ignorer une réservation donnée |

## Chevauchement de deux séjours (tableau rempli à la main avant de coder)

Un séjour occupe les nuits de l'arrivée (incluse) au départ (exclu) : c'est un segment ouvert à droite, `[arrivée, départ)`.

| Période 1 | Période 2 | Chevauchement ? |
|---|---|---|
| 10 → 14 janvier | 14 → 16 janvier | Non : le 14 est la nuit de départ du séjour 2 et le jour de départ du séjour 1, aucune nuit commune |
| 10 → 14 janvier | 13 → 15 janvier | Oui : la nuit du 13 est commune |
| 10 → 20 janvier | 12 → 13 janvier | Oui : le second séjour est entièrement contenu dans le premier |
| 10 → 12 janvier | 10 → 12 janvier | Oui : séjours identiques, les deux nuits sont communes |

**Question 1.**  arrivee < depart et depart > arrivee 

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | `2027-02-30` | Rejeter comme date invalide | Requête POST avec `curl` |
| 2 | R1 | Arrivée le jour même | Autoriser | Requête POST |
| 3 | R1 | Départ égal à l’arrivée | Rejeter | Requête POST |
| 4 | R1 | Départ avant l’arrivée | Rejeter | Requête POST |
| 5 | R1 | Arrivée dans le passé | Rejeter | Requête POST |
| 6 | R2 | Arrivée le jour du départ d'un séjour existant (Ylang, 16 → 18 janvier 2027) | Accepter : aucune nuit commune | Requête POST avec `curl` |
| 7 | R2 | Départ le jour de l'arrivée d'un séjour existant (Ylang, 8 → 10 janvier 2027 : départ le jour où Rakoto Andrianina arrive) | Accepter : aucune nuit commune (ses nuits s'arrêtent au 9, Rakoto commence au 10) | Requête POST avec `curl` |
| 8 | R2 | Une seule nuit en commun (Ylang, 13 → 15 janvier 2027, nuit du 13) | Refuser : chevauchement | Requête POST avec `curl` |
| 9 | R2 | Départ le jour du début d'une fermeture (Vanille, 27 février → 1er mars 2027) | Accepter : la fermeture commence au soir du 1er mars | Requête POST avec `curl` |
| 10 | R2 | Arrivée le jour de la fin d'une fermeture (Vanille, 8 → 10 mars 2027) | Accepter : `fin` est le premier jour de réouverture | Requête POST avec `curl` |
| 11 | R2 | Séjour couvrant toute la fermeture (Vanille, 1er → 8 mars 2027) | Refuser : la fermeture bloque comme une réservation | Requête POST avec `curl` |
| 12 | R2 | Numéro de bungalow inexistant (id 9) | Refuser : « Bungalow inconnu » | Requête POST avec `curl` |
| 13 | R2 | Disponibilité calculée en ignorant une réservation précise | Prévu par le paramètre `ignorer` de `Disponibilite::estLibre()` (utile pour modifier un séjour) | Script `php -r` : séjour de Rakoto ignoré → libre |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

*(à compléter au niveau 3)*

## Réponses aux questions

1. Voir la section « Chevauchement de deux séjours » ci-dessus : `a1 < d2 ET d1 > a2`, comparaisons strictes, bornes `[arrivée, départ)`.

2. Une arrivée le jour du départ d'un client précédent doit être acceptée car le bungalow est libre le soir même : le client qui part libère la chambre le matin et le nouveau client peut s'installer l'après-midi, après le ménage. Exemple de la vie réelle : dans un hôtel, le petit-déjeuner du samedi matin se termine, la chambre est nettoyée dans la journée, et un nouveau client arrive le samedi soir — le même jour calendaire héberge la fin d'un séjour et le début du suivant. Refuser cette arrivée ferait perdre une nuit de revenu à la gérante pour rien.

3. *(niveau 2, à compléter)*

4. *(niveau 2, à compléter)*

5. *(niveau 3, à compléter)*

6. *(niveau 3, à compléter)*

7. *(niveau 3, à compléter)*

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.

*(à compléter au fil du TP)*
