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
| 1 | 18/12 13h05 | 1 | IA (Kiro), demande « implémenter R2, la disponibilité ». Réponse gardée puis modifiée : classe `src/Disponibilite.php` avec une seule requête SQL (UNION ALL des réservations `CONFIRMEE` chevauchantes et des fermetures, paramètres liés, comparaisons strictes `arrivee < :depart AND depart > :arrivee`) et branchement dans `POST /devis`. Mes modifications : refus « Bungalow inconnu », paramètre `ignorer` pour écarter une réservation, formulation française des refus, remplissage de NOTES.md et des journaux | 2b2562d | `curl` avec date du jour simulée `2026-12-18` : refus occupe Ylang 14 → 16 et 13 → 15 janv., acceptés Ylang 16 → 18 et 8 → 10 janv., refus fermeture Vanille 2 → 4 mars, acceptés Vanille 27 fév. → 1 mars et 8 → 10 mars ; script `php -r` validant `ignorer` | Aucune réponse rejetée ; j'ai relu chaque comparaison (`<` strict) |
| 2 | 18/12 13h33 | 2 | IA (Kiro), demande « implémenter R8, la remise de longue durée ». Réponse gardée puis modifiée : classe `src/Remise.php` avec `pourcentageLongueDuree()` (paliers 7 et 14 nuits) et `montant()` ; j'ai imposé moi-même le calcul entier `intdiv(sous_total × pourcentage + 50, 100)` exigé par le TP (l'IA proposait d'abord un calcul à virgule flottante, rejeté pour respecter « aucun nombre à virgule dans les calculs d'argent »), et j'ai ajouté les lignes « Remise », « Montant de la remise » et « Net » au devis | e394484| `curl` avec date du jour `2026-12-18` : cas A aucune remise net 612 000 Ar ; cas B remise longue durée 10 % de 133 200 Ar, net 1 198 800 Ar ; cas F remise 15 % de 555 000 Ar, net 3 145 000 Ar ; seuils 6/7/13/14 nuits par script PHP | Réponse partiellement rejetée : arrondi en float remplacé par `intdiv` entier |
|  | 18/12 13h56 | 2 | Assistant IA (Copilot SDK), demande : implémenter R9, la remise de fidélité. Réponse reprise et vérifiée : classe `Fidelite` avec comptage SQL des réservations `CONFIRMEE` dont le départ est au plus tard la date simulée, comparaison du courriel sans tenir compte de la casse et des espaces périphériques, paliers 5 % / 8 % et exclusion si une nuit est de haute saison ; branchement au devis et sélection de la meilleure remise avec R8 | 3755c1a | Script PHP avec base SQLite en mémoire : 2 séjours terminés donnent 5 %, 5 donnent 8 %, séjour futur et annulé exclus, courriel en majuscules et espaces accepté ; fidélité exclue sur nuit de haute saison ; lint PHP | J'ai complété la réponse en conservant l'affichage du nombre réel de séjours même en haute saison ; aucun calcul monétaire en virgule flottante |
|  | 18/12 14h06 | 2 | Assistant IA (Copilot SDK), demande : choisir la meilleure remise sans cumul (R10). J’ai vérifié le branchement existant de `Remise::retenue()` au devis : le plus fort taux est retenu et la longue durée gagne en cas d’égalité | de60151 | Tests PHP : 10 % longue durée contre 8 % fidélité donne uniquement 10 % ; fidélité seule à 8 % est retenue ; égalité 10 %/10 % donne la longue durée ; vérification des devis C et D | Une seule remise est appliquée sur le sous-total ; pas d’addition ni de cumul |
|  | 18/12 14h15 | 2 | Assistant IA (Copilot SDK), demande : implémenter R11, la taxe de séjour. Création de `TaxeSejour::calculer()` et ajout au devis après le net remisé, avec total net + taxe | 5c50ac9 | Tests PHP : 3 adultes × 5 nuits = 30 000 Ar ; taxe limitée à 28 000 Ar pour 2 adultes sur 14 nuits ; enfants non comptés ; vérification par requête POST | Taxe calculée en entiers, 2 000 Ar par adulte sur sept nuits au maximum ; présentée comme payable sur place |
|  | 18/12 14h21 | 2 | Assistant IA (Copilot SDK), demande : implémenter R12, le calcul de l’acompte. Création de `Acompte::calculer()` et affichage séparé de l’acompte à verser en ligne, calculé sur le net après remise et hors taxe | d0ddfe9 | Tests PHP : 30 % arrondis au millier supérieur ; arrivée à moins de 7 jours exige le net entier ; arrivée exactement à 7 jours applique le taux normal ; vérification des cas B, F et G | Calcul entier ; acompte plafonné au net et non au total comprenant la taxe |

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
| 1 | niveau-1 | a8ccb08 |
| 2 | niveau-2 | b6d1efb |
| 3 | niveau-3 | e4210ee |

## Bilan personnel de l'usage de l'IA

Pour R2, l'IA m'a surtout fait gagner du temps sur l'écriture de la requête SQL de chevauchement et du squelette de la classe ; j'ai relu chaque comparaison (`<` strict, jamais `<=`) car c'est là que le piège des bornes se cachait, et j'ai complété moi-même les cas non demandés par l'IA (bungalow inconnu, réservation à ignorer). Je sais expliquer la condition `a1 < d2 ET d1 > a2` sur un dessin et modifier `Disponibilite` en séance si on me le demande.

Pour R8, j'ai gardé la structure de classe proposée par l'IA mais rejeté son arrondi à virgule flottante au profit de l'arrondi entier du TP (`intdiv(valeur × pourcentage + 50, 100)`) : c'est le point où une réponse « qui marche » aurait violé la consigne sur l'argent. Pour R9, le comptage utilise la date simulée et ne considère que les réservations confirmées dont le départ est passé ; l'exclusion haute saison porte sur toutes les nuits du séjour demandé. Pour R11, la taxe reste indépendante de la remise et s'arrête après la septième nuit, même si le séjour est plus long. Pour R12, l’acompte est calculé sur le net, sans taxe, et le seuil de sept jours se teste avec la date simulée.
