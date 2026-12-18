# Notes du binôme

**Binôme :** Tendry et Mihaja
**Groupe / classe :** P18 - A

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | R1, R3 | R2|
| 2 | R5, R6, R7 | R8, R9, R10, R11, R12|
| 3 | R13, R14| |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. L'unique condition couvrant les 4 cas, est que 2 reservations se chevauchent si l'arrivee du premier est avant le depart du deuxieme et l'arrivee du deuxieme est avant le depart du premier

2. La disponibilité doit accepter une arrivée le jour d'un départ car une reservation compte les nuits, pas les journees : le client parti le matin n'est plus la et donc le bungalow est disponible

3. Non cumulable (R10) : la remise existe pour le client mais on ne peut pas l'additionner a une autre remise, on garde seulement la plus forte

4. La taxe est de 28 000 Ar pour 14 nuits car R11 plafonne la taxe de sejour aux 7 premieres nuits (les nuits au-dela ne comptenet pas)

5. Les dates ont des penalites differents : si on les annules 13 jours avant, leurs penalites sont dans des seuils differentes.

6. Si elle supprimait la ligne avec `DELETE` elle perdrait l'information de ce qui a ete payee et la date ne pourrait pas calculer la penalite

7. Deux clients reservent le bungalow quand il n'y a encore dans la base. BEGIN IMMEDIATE empeche la base d'ecrire quand une transaction est deja en cours

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
