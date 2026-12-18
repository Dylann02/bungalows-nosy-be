# Journal de bord individuel

**Nom et prénom :** RAKOTOARVIONY Dylan Tiavina
**Numéro étudiant :** ETU003952
**Binôme avec :** RANAIVOSOA Owan (ETU004277) 

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 12h00 | 1 | Validation des dates (R1) | `15d8f2d`| Date invalide, arrivée dans le passé, départ égal ou avant l’arrivée : refus | Date du jour simulée 2026-12-18 |
| 2 | 18/12 12h26 | 1 | Contrôle de capacité (R3) |`0b1d22d` | Ylang 2/1, Vanille 2/5 : refus; Vanille 2/4 : accepté | Adultes + enfants/2 arrondi à l’entier supérieur |
| 3 | 18/12 12h31 | 1 | Durée et adulte obligatoire (R4) | `7aa2db8`| 0 adulte et 31 nuits : refus cumulés; 30 nuits : accepté | Date du jour simulée 2026-12-18 |
| 4 | 18/12 13h09 | 2 | Coefficient saisonnier par nuit (R5) |`ec9bb24` | Bornes haute, moyenne et basse saison vérifiées | Coefficient 150, 120 ou 100 |
| 5 | 18/12 13h14 | 2 | Calcul du prix par nuit (R6) | `5eb56e1`| Vanille : 4 février 180 000 Ar, 5 février 216 000 Ar, 16 juillet 324 000 Ar | Saison et week-end multipliés, arrondi entier |
| 6 | 18/12 13h17 | 2 | Durée minimale du séjour (R7) | `514d48f`| Noël : 3 nuits refusées; haute saison : 2 nuits refusées et 3 nuits acceptées | Vérification sur toutes les nuits, avec priorité à Noël |
| 7 | 18/12 14h39 | 3 | Pénalité d’annulation R13/R14 | `7a39f0d` | Calcul hors haute saison et en haute saison; refus réservation inconnue, déjà annulée et séjour terminé | Route `POST /annuler/@id` et classe `Annulation` testées |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `` | | |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `ee43539` |
| 2 | `niveau-2` | `08f3e6a` |
| 3 | `niveau-3` | `16449ef` |
