# Journal d'usage de l'IA individuel

**Nom et prénom :** NOM Prénom
**Numéro étudiant :** ETU0000
**Binôme avec :** NOM Prénom (ETU0000)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 | *(exemple)* 11h10 | Assistant X, modèle Y | Condition de chevauchement de deux périodes | Modifiée | `<=` remplacé par `<` après le tableau à la main | Tableau de l'énoncé : 4 cas sur 4 | `a1b2c3d` |
| 1 | 18/12 16h05 | Gemini apprentissage guidée | R10 : appliquer une seule remise, la plus avantageuse, avec priorité à la longue durée en cas d'égalité | Modifiée | Quelques modifications au calcul et au choix de la remise | Relecture du calcul | `669d506` |
| 2 | 18/12 16h25 | ChatGPT, Codex| R11 : taxe de séjour à payer sur place, 2 000 Ar par adulte par nuit sur les 7 premières nuits | Modifiée | Quelques modifications au calcul, à l'affichage et au stockage des données de taxe | Vérification du calcul pour 2 adultes sur 9 nuits | `2ee73e1` |
| 3 | 18/12 16h35 | ChatGPT, Codex | R12 : acompte de 30 % du net hors taxe, arrondi au millier supérieur, ou net entier si l'arrivée est dans moins de 7 jours | Modifiée | Quelques modifications au calcul de l'acompte et à l'affichage du montant à payer en ligne | Vérification du calcul de l'acompte | `7c76a77` |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré :
2. Une chose comprise grâce à elle :
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle :

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
