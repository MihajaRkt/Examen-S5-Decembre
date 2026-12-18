<?php

namespace src\controllers;

use Bungalows\Dates;
use Bungalows\Base;
use src\models\BungalowModel;
use src\models\SaisonModel;

require_once __DIR__ . '/../models/BungalowModel.php';
require_once __DIR__ . '/../models/SaisonModel.php';

class DevisController
{

    public static function create(): void
    {
        $saisie = \demande();
        $jour = \jourDuFormulaire();
        $erreurs = self::validation($saisie, $jour);

        \page([
            'saisie' => $saisie,
            'jour' => $jour,
            'resultat' => [
                'erreurs' => $erreurs,
                'lignes' => $erreurs === [] ? [[
                    'Prix du séjour',
                    self::getPrix($saisie['arrivee'], $saisie['depart'], (int) $saisie['id_bungalow']),
                ]] : [],
            ],
        ]);
    }

    public static function validation(array $saisie, string $jour): array
    {
        $erreurs = [];
        $arrivee = Dates::lire((string) ($saisie['arrivee'] ?? ''));
        $depart = Dates::lire((string) ($saisie['depart'] ?? ''));

        if ($arrivee === null || $depart === null) {
            return ['date' => 'Les dates doivent être de vraies dates au format AAAA-MM-JJ.'];
        }

        $dateDuJour = Dates::lire($jour);
        if ($dateDuJour === null) {
            return ['date' => 'La date du jour doit être une vraie date au format AAAA-MM-JJ.'];
        }

        if ($arrivee < $dateDuJour) {
            $erreurs['arrivee'] = 'La date d’arrivée ne peut pas être dans le passé.';
        }

        if ($depart <= $arrivee) {
            $erreurs['depart'] = 'La date de départ doit être strictement après la date d’arrivée.';
        }

        $bungalowModel = new BungalowModel(Base::ouvrir());
        $bungalow = $bungalowModel->find((int) ($saisie['id_bungalow'] ?? 0));

        if ($bungalow === null) {
            $erreurs['bungalow'] = 'Le bungalow demandé n’existe pas.';
        } else {
            $capacite = (int) $bungalow['capacite'];
            $adultes = (int) ($saisie['adultes'] ?? 0);
            $enfants = (int) ceil((int) ($saisie['enfants'] ?? 0) / 2);

            if ($capacite < ($enfants + $adultes)) {
                $erreurs['capacite'] = 'La capacité du bungalow est insuffisante.';
            }
        }

        if ($depart > $arrivee && Dates::ecartJours($saisie['arrivee'], $saisie['depart']) > 30) {
            $erreurs['duree'] = 'Un séjour dure 30 nuits au plus.';
        }

        if ((int) ($saisie['adultes'] ?? 0) < 1) {
            $erreurs['adultes'] = 'Il faut au moins un adulte.';
        }


        return $erreurs;
    }
    public static function calculPrix(array $saisie): float
    {
        $bungalowModel = new BungalowModel(Base::ouvrir());
        $bungalow = $bungalowModel->find((int) ($saisie['id_bungalow'] ?? 0));

        $nuits = Dates::ecartJours($saisie['arrivee'], $saisie['depart']);

        $remiseModel = new RemiseModel(Base::ouvrir());
        $remise = $remiseModel->findByNbNuits($nuits);

        $prixSansRemmise = $bungalow['prix_base'] * $nuits;
        $prixFinal = $prixSansRemmise * (1 - ($remise['valeur']/ 100));

        return $prixFinal;
    }


    public static function getPrix(string $date1, string $date2, int $idbungalow): int
    {
        $arrivee = Dates::lire($date1);
        $depart = Dates::lire($date2);
        if ($arrivee === null || $depart === null || $depart <= $arrivee) {
            throw new \InvalidArgumentException('Les dates du séjour sont invalides.');
        }

        $db = Base::ouvrir();
        $bungalow = (new BungalowModel($db))->find($idbungalow);
        if ($bungalow === null) {
            throw new \InvalidArgumentException('Le bungalow demandé n’existe pas.');
        }

        $prixBase = (int) $bungalow['prix_base'];
        $saison = new SaisonModel($db);
        $prixTotal = 0;

        foreach (Dates::nuits($date1, $date2) as $nuit) {
            $pourcentage = $saison->getPrixParDate($nuit);
            if ($pourcentage === null) {
                throw new \RuntimeException('Aucune saison tarifaire ne couvre la nuit ' . $nuit . '.');
            }

            $dateNuit = Dates::lire($nuit);
            if ($dateNuit === null) {
                throw new \RuntimeException('La nuit du séjour est invalide : ' . $nuit . '.');
            }

            $jourSemaine = (int) $dateNuit->format('N');
            $pourcentageWeekend = in_array($jourSemaine, [5, 6], true) ? 120 : 100;
            $prixTotal += intdiv(
                $prixBase * $pourcentage * $pourcentageWeekend + 5000,
                10000
            );
        }

        return $prixTotal;
    }
}
