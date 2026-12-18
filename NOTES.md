# Notes du binôme

**Binôme :** RAKOTOARVIONY Dylan Tiavina (A, ETU003952) et RANAIVOSOA Owan (B, ETU004277)
**Groupe / classe :**

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | R1, R3, R4 : validation de la demande | R2 : disponibilité |
| 2 | | |
| 3 | | |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

| Classe | Rôle |
|---|---|
| `Base` | Ouvre la base SQLite avec les données de démonstration |
| `Dates` | Vérifie les dates, calcule les écarts et génère les nuits |
| `Demande` | Valide les dates R1, la capacité R3 et le séjour R4 |

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | `2027-02-30` | Rejeter comme date invalide | Requête POST avec `curl` |
| 2 | R1 | Arrivée le jour même | Autoriser | Requête POST |
| 3 | R1 | Départ égal à l’arrivée | Rejeter | Requête POST |
| 4 | R1 | Départ avant l’arrivée | Rejeter | Requête POST |
| 5 | R1 | Arrivée dans le passé | Rejeter | Requête POST |
| 14 | R3 | Ylang 2 adultes + 1 enfant | Rejeter : 3 places pour 2 | Requête POST |
| 15 | R3 | Vanille 2 adultes + 4 enfants | Autoriser : 4 places pour 4 | Requête POST |
| 16 | R3 | Vanille 2 adultes + 5 enfants | Rejeter : 5 places pour 4 | Requête POST |
| 17 | R4 | 0 adulte | Rejeter : au moins un adulte | Requête POST |
| 18 | R4 | 31 nuits | Rejeter : plus de 30 nuits | Requête POST |
| 19 | R4 | Exactement 30 nuits | Autoriser | Requête POST |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. 
2. 

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
