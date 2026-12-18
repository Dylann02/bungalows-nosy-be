# Journal de bord individuel

Nom et prénom : RANAIVOSOA Owan 
Numéro étudiant : ETU004277
Binôme avec : RAKOTOARIVONY Dylan Tiavina


## Mode d'emploi

Copiez ce modèle sous le nom journal-ETU suivi de votre numéro, par exemple journal/journal-ETU1234.md. Chaque personne du binôme tient son propre journal : deux fichiers, aucun conflit à la fusion.
Remplissez-le au fil du travail, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
Le hash s'obtient avec git log --oneline : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
Validez et poussez le fichier avec le reste (git push) : il fait partie du dépôt public.


Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : Ajout du contrôle de capacité.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | (exemple) 18/12 10h50 | 1 | Contrôle de capacité (R3) | a1b2c3d | Vanille 2/5 : refus | Oubli de l'arrondi supérieur, corrigé |
| 1 | 18/12 12h21 | 1 | Validation des dates (R1), relue par moi | `15d8f2d` | Date invalide (`2027-02-30`), arrivée dans le passé, départ égal ou avant l'arrivée : refus | Relecture croisée du travail de A (voir ci-dessous) |
| 2 | 18/12 14h05 | 1 | Contrôle de disponibilité (R2) : classe `Disponibilite`, une seule requête SQL comptant réservations `CONFIRMEE` et fermetures chevauchantes, branchement dans `POST /devis` | 2b2562d | Date du jour simulée `2026-12-18`. Ylang 14 → 16 janv. : refus ; Ylang 13 → 15 janv. : refus (nuit commune) ; Ylang 16 → 18 janv. : accepté (arrivée le jour d'un départ) ; Vanille 2 → 4 mars : refus (fermeture) ; Vanille 27 fév. → 1 mars : accepté (départ le jour du début de fermeture) ; Vanille 8 → 10 mars : accepté (arrivée le jour de la réouverture) ; bungalow n° 9 : refus | Comparaisons strictes `<` / `>` pour les bornes ; paramètre `ignorer` prévu pour modifier un séjour existant |
| 3 | | | | | | |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `15d8f2d` | Les bornes de `Demande::validerDates()` sont correctes (arrivée le jour même permise, départ strictement après). Penser à ajouter R3 (capacité) et R4 (30 nuits, au moins un adulte) dans `POST /devis` avant de poser l'étiquette `niveau-1` : pour l'instant seul R1 y est branché. |  |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | niveau-1 | *(à compléter : étiquette à poser quand R3/R4 de A seront branchés dans `/devis` et poussés)* |
| 2 | niveau-2 | |
| 3 | niveau-3 | |
