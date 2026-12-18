<?php

namespace src\controllers;

use Bungalows\Dates;
use Bungalows\Base;
use src\models\BungalowModel;
use src\models\ReservationModel;
use src\models\SaisonModel;
use src\models\RemiseModel;
use src\models\TypeSaisonModel;

require_once __DIR__ . '/../models/BungalowModel.php';
require_once __DIR__ . '/../models/SaisonModel.php';
require_once __DIR__ . '/../models/RemiseModel.php';
require_once __DIR__ . '/../models/ReservationModel.php';
require_once __DIR__ . '/../models/TypeSaisonModel.php';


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
                'lignes' => $erreurs === [] ? [
                    [
                        'Prix du séjour',
                        self::calculPrixParSaison($saisie['arrivee'], $saisie['depart'], (int) $saisie['id_bungalow']),
                    ]
                ] : [],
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
    public static function calculPrixNbNuits(array $saisie): float
    {
        $bungalowModel = new BungalowModel(Base::ouvrir());
        $bungalow = $bungalowModel->find((int) ($saisie['id_bungalow'] ?? 0));

        $nuits = Dates::ecartJours($saisie['arrivee'], $saisie['depart']);

        $remiseModel = new RemiseModel(Base::ouvrir());
        $remise = $remiseModel->findByNbNuits($nuits);

        $prixSansRemmise = $bungalow['prix_base'] * $nuits;
        $prixFinal = $prixSansRemmise * (1 - ($remise['valeur'] / 100));

        return $prixFinal;
    }


    public static function calculPrixParSaison(string $date1, string $date2, int $idbungalow): int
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

    public static function calculPrixNbSejours(array $saisie): float
    {
        $bungalowModel = new BungalowModel(Base::ouvrir());
        $bungalow = $bungalowModel->find((int) ($saisie['id_bungalow'] ?? 0));
        if ($bungalow === null) {
            return 0.0;
        }

        $arrivee = (string) ($saisie['arrivee'] ?? '');
        $depart = (string) ($saisie['depart'] ?? '');
        $nuits = Dates::ecartJours($arrivee, $depart);
        $prixBase = (float) $bungalow['prix_base'] * $nuits;

        $dateDuJourObj = Dates::lire((string) ($saisie['jour'] ?? ''));
        $dateDuJour = $dateDuJourObj ? $dateDuJourObj->format('Y-m-d') : date('Y-m-d');

        $email = mb_strtolower(trim((string) ($saisie['email'] ?? '')));

        $reservationModel = new ReservationModel(Base::ouvrir());
        $reservationsFinis = $reservationModel->findReservationsTermine($dateDuJour, $email);
        $nbSejours = count($reservationsFinis);

        // Vérification haute saison sur au moins une nuit du séjour
        $nuitsDemandees = Dates::nuits($arrivee, $depart);
        $enHauteSaison = false;

        $typeSaisonModel = new TypeSaisonModel(Base::ouvrir());
        $typeHaute = $typeSaisonModel->findByLibelle('haute');

        if ($typeHaute !== null) {
            $saisonModel = new SaisonModel(Base::ouvrir());
            $saisonsHautes = $saisonModel->findByType((int) $typeHaute['id']);

            foreach ($saisonsHautes as $saison) {
                foreach ($nuitsDemandees as $nuit) {
                    $moisJour = substr($nuit, 5, 5);
                    $debut = (string) $saison['date_debut'];
                    $fin = (string) $saison['date_fin'];
                    $dansSaison = $debut <= $fin
                        ? ($moisJour >= $debut && $moisJour <= $fin)
                        : ($moisJour >= $debut || $moisJour <= $fin);
                    if ($dansSaison) {
                    $enHauteSaison = true;
                    break;
                    }
                }
                if ($enHauteSaison) {
                    break;
                }
            }
        }

        $tauxFidelite = 0.0;
        if (!$enHauteSaison) {
            $remiseModel = new RemiseModel(Base::ouvrir());
            $remiseSejour = $remiseModel->findByNbSejours($nbSejours);
            $tauxFidelite = (float) ($remiseSejour['valeur'] ?? 0.0);
        }

        return $prixBase * (1 - ($tauxFidelite / 100));
    }
}
