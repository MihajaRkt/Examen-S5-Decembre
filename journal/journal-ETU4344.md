# Journal de bord individuel

**Nom et prénom :** RAKOTOARISOA Mihaja Mamy Sarobidy
**Numéro étudiant :** ETU004344
**Binôme avec :** RALAIARIMANGA Tendrisoa Nantenaina (ETU004029)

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
| 1 | 18/12 12h20 | 1 | Contrôle des chevauchements (R2) | 4a591ec | Réserver pour le 12/01 avec une réservation déjà dispo sur 10-01 -> 14-01 | |
| 2 | 18/12 14h20 | 2 | Remise de prix pour un nombre de nuits minimum(R8) | f56d54f | Test du prix pour une réservation de 18/12 à 25/12 | |
| 3 | 18/12 15h45 | 2 | Remise de prix pour un nombre de séjours minimum (avec exception de haute saison) (R9) | b83a1a3 | Test 12-12 à 14-12 et 18-12 à 25-12 pour Rakoto Andrianina |
| 4 | 18/12 16h05 | 2 | Choix de la meilleure offre pour les remises: plus grand pourcentage (R10) | 669d506 | Test 04-12 et 12-12 pour voir le meilleur entre le nb de sejours terminés et le nb de nuits à passer | |
| 5 | 18/12 16h25 | 2 | Ajout de taxe sur le calcul de devis (R11)| 2ee73e1 | Test pour 2 adultes et 4 enfants sur le bungalow à 6 places | |
| 6 | 18/12 16h35 | 2 | Ajour de acompte sur le total de devis (R12) | 7c76a77 | Test simple pour le calcul d'acompte | |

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
| 1 | `niveau-1` | e91cc96 |
| 2 | `niveau-2` | 94e8e61 |
| 3 | `niveau-3` | |
