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
| 2 | 18/12 13h05 | 1 | Contrôle de disponibilité (R2) : classe `Disponibilite`, une seule requête SQL comptant réservations `CONFIRMEE` et fermetures chevauchantes, branchement dans `POST /devis` | 2b2562d | Date du jour simulée `2026-12-18`. Ylang 14 → 16 janv. : refus ; Ylang 13 → 15 janv. : refus (nuit commune) ; Ylang 16 → 18 janv. : accepté (arrivée le jour d'un départ) ; Vanille 2 → 4 mars : refus (fermeture) ; Vanille 27 fév. → 1 mars : accepté (départ le jour du début de fermeture) ; Vanille 8 → 10 mars : accepté (arrivée le jour de la réouverture) ; bungalow n° 9 : refus | Comparaisons strictes `<` / `>` pour les bornes ; paramètre `ignorer` prévu pour modifier un séjour existant |
| 3 | 18/12 13h33 | 2 | Remise de longue durée (R8) : classe `src/Remise.php` (`pourcentageLongueDuree` 10 % dès 7 nuits, 15 % dès 14 ; `montant` en ariary entiers, `intdiv(sous_total × pourcentage + 50, 100)`), branchement dans `POST /devis` avec lignes « Remise », « Montant de la remise » et « Net » | e394484 | Date du jour `2026-12-18`. Cas A : Vanille 4 → 7 fév., 3 nuits, aucune remise, net 612 000 Ar ; cas B : Vanille 8 → 15 fév., 7 nuits, remise 10 % de 133 200 Ar, net 1 198 800 Ar ; cas F : Baobab 1er → 15 mars, 14 nuits, remise 15 % de 555 000 Ar, net 3 145 000 Ar ; seuils 6/7/13/14 nuits testés par script PHP | Montants entiers uniquement, arrondi 0,5 vers le haut ; remise calculée sur le seul sous-total des nuits, comme demandé par R8 |
|  | 18/12 13h56 | 2 | Remise de fidélité (R9) : comptage des séjours confirmés terminés à la date du jour, courriel insensible à la casse et aux espaces périphériques, paliers 5 % dès 2 séjours et 8 % dès 5 ; remise exclue si une nuit est en haute saison | 3755c1a | Cas D : Faly, 5 séjours terminés, remise fidélité 8 % ; cas D2 : Rakoto, 2 séjours terminés, remise fidélité 5 % ; cas E : haute saison, remise fidélité écartée ; futur et annulé exclus du comptage | Le nombre réel de séjours reste affiché même si la remise n'est pas applicable ; courriel normalisé dans la requête préparée |
|  | 18/12 14h06 | 2 | Choix de la meilleure remise sans cumul (R10) : comparer la remise de longue durée à la remise de fidélité et retenir le pourcentage le plus élevé ; en cas d’égalité, retenir la longue durée | de60151 | Cas C : 10 % longue durée contre 8 % fidélité, seule la longue durée est appliquée ; cas D : seule la fidélité à 8 % est appliquée ; égalité 10 %/10 % testée avec la longue durée prioritaire | Le devis applique un seul taux au sous-total ; aucun cumul des deux remises |
|  | 18/12 14h15 | 2 | Calcul de la taxe de séjour (R11) : 2 000 Ar par adulte et par nuit, plafonnée aux sept premières nuits, sans remise et à payer sur place ; ajout du total net + taxe au devis | 5c50ac9 | Cas D : 3 adultes × 5 nuits = 30 000 Ar ; cas F : 2 adultes × 7 nuits = 28 000 Ar même pour 14 nuits ; cas H : enfants exonérés ; cas B : taxe ajoutée après remise | Calcul en ariary entiers, indépendant du pourcentage de remise |
|  | 18/12 14h21 | 2 | Calcul de l’acompte (R12) : 30 % du net après remise, arrondi au millier supérieur et plafonné au net ; si l’arrivée est dans moins de 7 jours, acompte égal au net entier | d0ddfe9 | Cas B : acompte de 360 000 Ar ; cas F : acompte de 944 000 Ar ; cas G avec date du jour 26 février et arrivée 1er mars : acompte égal au net ; seuil de 7 jours et net inférieur au millier vérifiés par test PHP | Calcul entier sans nombre flottant ; l’acompte est distinct du total incluant la taxe |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `15d8f2d` | Les bornes de `Demande::validerDates()` sont correctes (arrivée le jour même permise, départ strictement après). Penser à ajouter R3 (capacité) et R4 (30 nuits, au moins un adulte) dans `POST /devis` avant de poser l'étiquette `niveau-1` : pour l'instant seul R1 y est branché. |  |
| 2 | `514d48f` (R5 à R7 : `ec9bb24`, `5eb56e1`, `514d48f`) | `Saison::coefficient()` compare des textes `AAAA-MM-JJ` tronqués au `MM-JJ` : les bornes annoncées (15 juil./15 sept., 15 déc./5 janv., etc.) sont exactes et inclusives. `Tarification::prixNuit()` respecte l'arrondi entier `intdiv(x + 5000, 10000)` et la majoration week-end multiplicative. Remarque mineure : la liste des nuits est construite deux fois (une fois dans `Demande::validerSejourMinimal()`, une fois dans la route) — sans effet sur l'exactitude, à mutualiser si on touche encore ces fichiers. R7 vérifié sur les trois cas du jeu d'essai. |  |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | niveau-1 | a8ccb08 |
| 2 | niveau-2 | *(à compléter : après R10 à R12 et relecture croisée)* |
| 3 | niveau-3 | |
