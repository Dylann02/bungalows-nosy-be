# Journal d'usage de l'IA individuel

**Nom et prénom :** RANAIVOSOA Owan 
**Numéro étudiant :** ETU004277
**Binôme avec :** RAKOTOARIVONY Dylan Tiavina ETU003952

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | *(exemple)* 18/12 10h50 | 1 | Contrôle de capacité (R3) | `a1b2c3d` | Vanille 2/5 : refus | Oubli de l'arrondi supérieur, corrigé |
| 1 | 18/12 14h05 | 1 | IA (Kiro), demande « implémenter R2, la disponibilité ». Réponse gardée puis modifiée : classe `src/Disponibilite.php` avec une seule requête SQL (UNION ALL des réservations `CONFIRMEE` chevauchantes et des fermetures, paramètres liés, comparaisons strictes `arrivee < :depart AND depart > :arrivee`) et branchement dans `POST /devis`. Mes modifications : refus « Bungalow inconnu », paramètre `ignorer` pour écarter une réservation, formulation française des refus, remplissage de NOTES.md et des journaux | 2b2562d | `curl` avec date du jour simulée `2026-12-18` : refus occupe Ylang 14 → 16 et 13 → 15 janv., acceptés Ylang 16 → 18 et 8 → 10 janv., refus fermeture Vanille 2 → 4 mars, acceptés Vanille 27 fév. → 1 mars et 8 → 10 mars ; script `php -r` validant `ignorer` | Aucune réponse rejetée ; j'ai relu chaque comparaison (`<` strict) |
| 2 | | | | | | |
| 3 | | | | | | |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | | | |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | niveau-1 | |
| 2 | niveau-2 | |
| 3 | niveau-3 | |

## Bilan personnel de l'usage de l'IA

Pour R2, l'IA m'a surtout fait gagner du temps sur l'écriture de la requête SQL de chevauchement et du squelette de la classe ; j'ai relu chaque comparaison (`<` strict, jamais `<=`) car c'est là que le piège des bornes se cachait, et j'ai complété moi-même les cas non demandés par l'IA (bungalow inconnu, réservation à ignorer). Je sais expliquer la condition `a1 < d2 ET d1 > a2` sur un dessin et modifier `Disponibilite` en séance si on me le demande. Les réponses de l'IA non conformes aux conventions du TP (dates passées en paramètre, montants entiers) seront écartées aux niveaux suivants.

