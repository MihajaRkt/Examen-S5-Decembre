<?php
namespace app\controllers;

use app\models\ReservationModel;
use Bungalows\Base;
use Bungalows\Dates;

class ReservationController
{
    public function getReservations(): array
    {
        $model = new ReservationModel(Base::ouvrir());
        return $model->getReservations();
    }

    public function chevauchement(
        string $debut,
        string $fin,
        int $idBungalow,
        array $reservations,
        array $fermetures = []
    ): array {
        $nuitsDemandees = Dates::nuits($debut, $fin);
        if ($nuitsDemandees === []) {
            return [];
        }

        $conflits = [];

        foreach ($reservations as $r) {
            if ((int) ($r['id_bungalow'] ?? 0) !== $idBungalow) {
                continue;
            }
            if (($r['statut'] ?? '') !== 'CONFIRMEE') {
                continue;
            }
            if (array_intersect($nuitsDemandees, Dates::nuits($r['arrivee'], $r['depart'])) !== []) {
                $conflits[] = $r;
            }
        }

        foreach ($fermetures as $f) {
            if ((int) ($f['id_bungalow'] ?? 0) !== $idBungalow) {
                continue;
            }
            if (array_intersect($nuitsDemandees, Dates::nuits($f['arrivee'], $f['depart'])) !== []) {
                $conflits[] = $f;
            }
        }

        return $conflits;
    }

    public static function validationReservation(array $saisie, string $jour): array
    {
        $erreurs = DevisController::validation($saisie, $jour);
        if ($erreurs !== []) {
            return $erreurs;
        }

        $arrivee = (string) ($saisie['arrivee'] ?? '');
        $depart = (string) ($saisie['depart'] ?? '');
        if ($arrivee >= $depart) {
            $erreurs[] = 'La date de départ doit être strictement après la date d’arrivée.';
        }

        if ((int) ($saisie['id_bungalow'] ?? 0) <= 0) {
            $erreurs[] = 'Veuillez sélectionner un bungalow valide.';
        }

        return $erreurs;
    }

    public static function demandeChevauche(): void
    {
        $saisie = \demande();
        $jour = \jourDuFormulaire();
        $erreurs = self::validationReservation($saisie, $jour);

        $conflits = [];
        if ($erreurs === []) {
            $rc = new self();
            $reservations = $rc->getReservations();
            $fermetures = [];

            $conflits = $rc->chevauchement(
                $saisie['arrivee'],
                $saisie['depart'],
                $saisie['id_bungalow'],
                $reservations,
                $fermetures
            );

            if ($conflits !== []) {
                $erreurs[] = 'Au moins une nuit est déjà réservée ou fermée.';
            }
        }

        $message = $erreurs !== []
            ? [
                'type' => 'erreur',
                'texte' => $conflits !== []
                    ? 'Chevauchement détecté : ce bungalow est déjà indisponible sur ces dates.'
                    : 'Demande de réservation invalide.',
            ]
            : [
                'type' => 'ok',
                'texte' => 'Dates disponibles.',
            ];

        \page([
            'saisie' => $saisie,
            'jour' => $jour,
            'message' => $message,
            'resultat' => [
                'erreurs' => $erreurs,
                'lignes' => $erreurs === [] ? [
                    ['Arrivée', $saisie['arrivee']],
                    ['Départ', $saisie['depart']],
                ] : [],
                'reservable' => $erreurs === [],
            ],
        ]);
    }
}