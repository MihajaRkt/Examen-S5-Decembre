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

        $db = Base::ouvrir();
        $bungalowModel = new BungalowModel($db);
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

        if ($depart > $arrivee) {
            $nuits = Dates::nuits($saisie['arrivee'], $saisie['depart']);
            $nombreNuits = count($nuits);
            if ($nombreNuits > 30) {
                $erreurs['duree'] = 'Un séjour dure 30 nuits au plus.';
            }

            $nuitsMinimum = self::nuitMinimum($saisie['arrivee'], $saisie['depart'], $nuits, $db);

            if ($nombreNuits < $nuitsMinimum) {
                $erreurs['sejour_minimal'] = 'Le séjour doit durer au moins ' . $nuitsMinimum . ' nuits.';
            }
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

        $sousTotal = (float) $bungalow['prix_base'] * $nuits;
        return $sousTotal;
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

    /** Taxe sur place : 2 000 Ar par adulte, limitée aux sept premières nuits. */
    public static function calculTaxeSejour(array $saisie): int
    {
        $arrivee = Dates::lire((string) ($saisie['arrivee'] ?? ''));
        $depart = Dates::lire((string) ($saisie['depart'] ?? ''));
        if ($arrivee === null || $depart === null || $depart <= $arrivee) {
            throw new \InvalidArgumentException('Les dates du séjour sont invalides.');
        }

        $config = self::configurationTarifs();
        $nuitsTaxables = min($config['taxe_nuits_max'], Dates::ecartJours($arrivee->format('Y-m-d'), $depart->format('Y-m-d')));
        $adultes = max(0, (int) ($saisie['adultes'] ?? 0));
        return $config['taxe_adulte_nuit'] * $adultes * $nuitsTaxables;
    }

    /** Acompte sur le net (hors taxe) : arrondi au millier supérieur, sauf arrivée proche. */
    public static function calculAcompte(float $net, string $arrivee, string $jour): int
    {
        $dateArrivee = Dates::lire($arrivee);
        $dateJour = Dates::lire($jour);
        if ($dateArrivee === null || $dateJour === null) {
            throw new \InvalidArgumentException('La date d’arrivée ou la date du jour est invalide.');
        }

        $config = self::configurationTarifs();
        if (Dates::ecartJours($jour, $arrivee) < $config['acompte_delai_jours']) {
            return (int) $net;
        }

        $acompteArrondi = (int) (ceil(($net * $config['acompte_pourcentage'] / 100) / $config['acompte_arrondi']) * $config['acompte_arrondi']);
        return min((int) $net, $acompteArrondi);
    }

    /** Nombre d'adultes et de nuits retenus pour rendre la taxe vérifiable en réservation. */
    public static function detailsTaxeSejour(array $saisie): array
    {
        $arrivee = Dates::lire((string) ($saisie['arrivee'] ?? ''));
        $depart = Dates::lire((string) ($saisie['depart'] ?? ''));
        if ($arrivee === null || $depart === null || $depart <= $arrivee) {
            throw new \InvalidArgumentException('Les dates du séjour sont invalides.');
        }
        $adultes = max(0, (int) ($saisie['adultes'] ?? 0));
        $nuits = min(7, Dates::ecartJours($arrivee->format('Y-m-d'), $depart->format('Y-m-d')));
        return [
            'adultes_taxables' => $adultes,
            'nuits_taxables' => $nuits,
            'taxe' => 2000 * $adultes * $nuits
        ];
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

        $dateArrivee = Dates::lire($arrivee);
        $dateDepart = Dates::lire($depart);
        if ($dateArrivee === null || $dateDepart === null || $dateDepart <= $dateArrivee) {
            throw new \InvalidArgumentException('Les dates du séjour sont invalides.');
        }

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

        return $prixBase;
    }

    /** Recalcule les critères depuis la saisie et renvoie le prix après la meilleure remise. */
    public static function calculMeilleureOffre(array $saisie): float
    {
        $sousTotal = self::calculPrixParSaison(
            (string) ($saisie['arrivee'] ?? ''),
            (string) ($saisie['depart'] ?? ''),
            (int) ($saisie['id_bungalow'] ?? 0)
        );
        $nuits = Dates::ecartJours((string) $saisie['arrivee'], (string) $saisie['depart']);
        $dateJour = Dates::lire((string) ($saisie['jour'] ?? ''))?->format('Y-m-d') ?? date('Y-m-d');
        $email = mb_strtolower(trim((string) ($saisie['email'] ?? '')));
        $sejoursTermines = count((new ReservationModel(Base::ouvrir()))->findReservationsTermine($dateJour, $email));

        $nuitsDemandees = Dates::nuits((string) $saisie['arrivee'], (string) $saisie['depart']);
        $enHauteSaison = false;
        $typeHaute = (new TypeSaisonModel(Base::ouvrir()))->findByLibelle('haute');
        if ($typeHaute !== null) {
            $saisons = (new SaisonModel(Base::ouvrir()))->findByType((int) $typeHaute['id']);
            foreach ($saisons as $saison) {
                foreach ($nuitsDemandees as $nuit) {
                    $jour = substr($nuit, 5, 5);
                    $debut = (string) $saison['date_debut'];
                    $fin = (string) $saison['date_fin'];
                    if ($debut <= $fin ? ($jour >= $debut && $jour <= $fin) : ($jour >= $debut || $jour <= $fin)) {
                        $enHauteSaison = true;
                        break 2;
                    }
                }
            }
        }

        $remises = new RemiseModel(Base::ouvrir());
        $remiseDuree = $remises->findByNbNuits($nuits);
        $tauxDuree = (float) ($remiseDuree['valeur'] ?? 0);

        $tauxFidelite = 0.0;
        if (!$enHauteSaison) {
            $remiseFidelite = $remises->findByNbSejours($sejoursTermines);
            $tauxFidelite = (float) ($remiseFidelite['valeur'] ?? 0);
        }

        // À taux égal, la remise de longue durée est prioritaire.
        $tauxChoisi = $tauxDuree >= $tauxFidelite ? $tauxDuree : $tauxFidelite;
        return $sousTotal - self::calculMontantRemise($sousTotal, $tauxChoisi);
    }

    private static function calculMontantRemise(float $sousTotal, float $pourcentage): int
    {
        return (int) floor($sousTotal * $pourcentage / 100 + 0.5);
    }

    private static function configurationTarifs(): array
    {
        $valeurs = Base::ouvrir()->query('SELECT cle, valeur FROM configuration')->fetchAll(\PDO::FETCH_KEY_PAIR);
        return [
            'taxe_adulte_nuit' => (int) ($valeurs['taxe_adulte_nuit'] ?? 2000),
            'acompte_pourcentage' => (int) ($valeurs['acompte_pourcentage'] ?? 30),
            'acompte_arrondi' => (int) ($valeurs['acompte_arrondi'] ?? 1000),
            'taxe_nuits_max' => (int) ($valeurs['taxe_nuits_max'] ?? 7),
            'acompte_delai_jours' => (int) ($valeurs['acompte_delai_jours'] ?? 7),
        ];
    }

    private static function nuitMinimum($arrivee, $depart, $nuits, $db)
    {
        $noel = false;
        $hauteSaison = false;
        $saisonModel = new SaisonModel($db);
        foreach ($nuits as $nuit) {
            $moisJour = substr($nuit, 5, 5);
            if ($moisJour >= '12-24' || $moisJour <= '01-01') {
                $noel = true;
                break;
            }

            $pourcentage = $saisonModel->getPrixParDate($nuit);
            if ($pourcentage === null) {
                throw new \RuntimeException('Aucune saison tarifaire ne couvre la nuit ' . $nuit . '.');
            }
            if ($pourcentage === 150) {
                $hauteSaison = true;
            }
        }

        $nuitsMinimum = $noel ? 5 : ($hauteSaison ? 3 : 1);

        return $nuitsMinimum;
    }
}
