# Journal d'usage de l'IA individuel

**Nom et prénom :** RAKOTOARVIONY Dylan Tiavina
**Numéro étudiant :** ETU003952
**Binôme avec :** RANAIVOSOA Owan (ETU004277) 

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 | *(exemple)* 11h10 | Assistant X, modèle Y | Condition de chevauchement de deux périodes | Modifiée | `<=` remplacé par `<` après le tableau à la main | Tableau de l'énoncé : 4 cas sur 4 | `a1b2c3d` |
| 1 | 12h00 | Copilot, modèle assistant | Implémenter uniquement R1 dans les conventions du projet | Gardée | Classe `Demande::validerDates()`, route `POST /devis`, refus de dates invalides, passées ou dans le mauvais ordre | Dates invalide, passée et départ égal ou antérieur testés par `curl` | |
| 2 | 12h26 | Copilot, modèle assistant | Implémenter R3 pour le contrôle de capacité | Gardée | Méthode `Demande::validerCapacite()` avec arrondi supérieur du nombre d’enfants | Ylang 2 adultes/1 enfant, Vanille 2/4 et 2/5 testés | |
| 3 | 12h31 | Copilot, modèle assistant | Implémenter R4 pour l’adulte obligatoire et 30 nuits maximum | Gardée | Méthode `Demande::validerSejour()` ajoutée; refus cumulés avec R3 | 0 adulte, 31 nuits et 30 nuits testés |
| 4 | 13h09 | Copilot, modèle assistant | Implémenter uniquement les coefficients saisonniers R5 | Gardée | Ajout de `Saison::coefficient()` avec validation de date | Bornes des saisons et dates invalides testées | |
| 5 | 13h14 | Copilot, modèle assistant | Implémenter R6 : prix par nuit avec saison et majoration du week-end | Gardée | Ajout de `Tarification::prixNuit()` et affichage du détail nuit par nuit et du sous-total dans le devis | Exemples Vanille du 4 février, 5 février et 16 juillet vérifiés | |
| 6 | 13h17 | Copilot, modèle assistant | Implémenter R7 et combiner ses refus avec ceux de disponibilité | Gardée | Ajout du contrôle des nuits de Noël et de haute saison après R1, R3 et R4 | Exemples Noël, haute saison et basse saison testés | |
| 7 | 14h39 | Copilot, modèle SDK | Implémenter R13/R14 : pénalité d’annulation, table de décision, remboursement et reste dû | Gardée | Ajout de `Annulation::pourcentage()`, `Annulation::penalite()` et `calculer()`, puis ajout de la route `POST /annuler/@id` avec les refus demandés | Bornes 14/7/5 jours hors haute saison et 28/13/4/3 jours en haute saison vérifiées; arrondi entier et refus testés | |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : Aucun cas d'erreur observé lors des tests R1, R3 et R4; j'ai vérifié les résultats directement avec `curl` et le code PHP.
2. Une chose comprise grâce à elle : Les dates en texte permettent des comparaisons strictes et `Dates::lire()` rejette les dates impossibles.
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : R7 — cinq nuits minimum si une nuit tombe du 24 décembre au 1er janvier; sinon trois nuits en haute saison; sinon une nuit.

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
