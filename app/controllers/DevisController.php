<?php

namespace app\controllers;

use Bungalows\Dates;
use Bungalows\Base;
use app\models\BungalowModel;

require_once __DIR__ . '/../models/BungalowModel.php';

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
                'lignes' => $erreurs === [] ? [['valides']] : [],
            ],
        ]);
    }

    public static function validation(array $saisie, string $jour): array
    {
        $erreurs = [];
        $arrivee = Dates::lire((string) ($saisie['arrivee'] ?? ''));
        $depart = Dates::lire((string) ($saisie['depart'] ?? ''));

        // verification des dates
        if ($arrivee === null || $depart === null) {
            $erreurs['date'] = 'Les dates doivent être de vraies dates au format AAAA-MM-JJ.';
        }

        $dateDuJour = Dates::lire($jour);
        if ($dateDuJour === null) {
            $erreurs['date'] = 'La date du jour doit être une vraie date au format AAAA-MM-JJ.';
        }

        if ($depart < $arrivee) {
            $erreurs['date'] = 'La date de départ doit être strictement après la date d’arrivée.';
        }

        // adulte et enfant 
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

        // duree sejour
        $duree = Dates::ecartJours($saisie['arrivee'], $saisie['depart']);
        if ($duree > 30) {
            $erreurs['duree'] = 'Un séjour dure 30 nuits au plus';
        }

        if ($saisie['adultes'] < 1) {
            $erreurs['adultes'] = 'If faut au mois un adulte';
        }

        return $erreurs;
    }
}
