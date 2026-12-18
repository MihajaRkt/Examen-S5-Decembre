<?php

namespace src\controllers;

use Bungalows\Base;
use Bungalows\Dates;
use src\models\ReservationModel;
use src\models\SaisonModel;

require_once __DIR__ . '/../models/ReservationModel.php';
require_once __DIR__ . '/../models/SaisonModel.php';

class Annulation
{
    public static function annuler(string $id): void
    {
        $date = \jourDuFormulaire();
        $erreurs = [];
        $lignes = [];
        $reservationId = (int) $id;

        $db = Base::ouvrir();
        $reservations = new ReservationModel($db);
        $reservation = $reservationId > 0 ? $reservations->findById($reservationId) : null;

        if ($reservation === null) {
            $erreurs[] = 'Réservation inconnue.';
        } elseif ($reservation['statut'] !== 'CONFIRMEE') {
            $erreurs[] = 'Cette réservation est déjà annulée.';
        } elseif (Dates::lire($date) === null) {
            $erreurs[] = 'La date d’annulation doit être une vraie date au format AAAA-MM-JJ.';
        } elseif ($date >= $reservation['depart']) {
            $erreurs[] = 'Une réservation ne peut pas être annulée le jour du départ ou après.';
        } else {
            $pourcentageSaison = (new SaisonModel($db))->getPrixParDate($reservation['arrivee']);
            if ($pourcentageSaison === null) {
                throw new \RuntimeException(
                    'Aucune saison tarifaire ne couvre la nuit ' . $reservation['arrivee'] . '.'
                );
            }

            $hauteSaison = $pourcentageSaison === 150;
            $joursAvant = Dates::ecartJours($date, $reservation['arrivee']);
            $pourcentagePenalite = self::pourcentagePenalite($joursAvant, $hauteSaison);
            $penalite = intdiv((int) $reservation['net'] * $pourcentagePenalite + 50, 100);
            $remboursement = max(0, (int) $reservation['verse'] - $penalite);
            $resteDu = max(0, $penalite - (int) $reservation['verse']);

            if (!$reservations->annuler($reservationId, $date, $penalite, $remboursement)) {
                $erreurs[] = 'La réservation a déjà été annulée.';
            } else {
                $lignes = [
                    ['Pénalité (' . $pourcentagePenalite . ' % du net)', $penalite],
                    ['Remboursement', $remboursement],
                    ['Reste dû', $resteDu],
                ];
            }
        }

        \page([
            'jour' => $date,
            'message' => $erreurs === []
                ? ['type' => 'ok', 'texte' => 'Annulation enregistrée.']
                : ['type' => 'erreur', 'texte' => 'Annulation refusée.'],
            'resultat' => [
                'erreurs' => $erreurs,
                'lignes' => $lignes,
            ],
        ]);
    }

    private static function pourcentagePenalite(int $joursAvant, bool $hauteSaison): int
    {
        if ($joursAvant >= ($hauteSaison ? 28 : 14)) {
            return 0;
        }
        if ($joursAvant >= ($hauteSaison ? 14 : 7)) {
            return 30;
        }
        if ($joursAvant >= ($hauteSaison ? 4 : 2)) {
            return 70;
        }
        return 100;
    }
}