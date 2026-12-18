<?php

namespace app\controllers;

use Flight;
use Bungalows\Dates;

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
                'lignes' => $erreurs === [] ? [['Dates', 'valides']] : [],
            ],
        ]);
    }

    public static function validation(array $saisie, string $jour): array
    {
        $arrivee = Dates::lire((string) ($saisie['arrivee'] ?? ''));
        $depart = Dates::lire((string) ($saisie['depart'] ?? ''));

        if ($arrivee === null || $depart === null) {
            return ['Les dates doivent être de vraies dates au format AAAA-MM-JJ.'];
        }

        $dateDuJour = Dates::lire($jour);
        if ($dateDuJour === null) {
            return ['La date du jour doit être une vraie date au format AAAA-MM-JJ.'];
        }

        if ($depart < $arrivee) {
            return ['La date de départ doit être strictement après la date d’arrivée.'];
        }

        return [];
    }
}
