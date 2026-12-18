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

    public function getFermetures(): array
    {
        $model = new ReservationModel(Base::ouvrir());
        return $model->getFermetures();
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
        return DevisController::validation($saisie, $jour);
    }

    public static function demandeDevis(): void
    {
        $saisie = \demande();
        $jour = \jourDuFormulaire();
        $erreurs = self::validationReservation($saisie, $jour);

        $conflits = [];
        $arrivee = Dates::lire((string) ($saisie['arrivee'] ?? ''));
        $depart = Dates::lire((string) ($saisie['depart'] ?? ''));
        if (
            $arrivee !== null && $depart !== null && $depart > $arrivee
            && (int) ($saisie['id_bungalow'] ?? 0) > 0
        ) {
            $rc = new self();
            $reservations = $rc->getReservations();
            $fermetures = $rc->getFermetures();

            $conflits = $rc->chevauchement(
                $arrivee->format('Y-m-d'),
                $depart->format('Y-m-d'),
                (int) $saisie['id_bungalow'],
                $reservations,
                $fermetures
            );

            if ($conflits !== []) {
                $erreurs[] = 'Au moins une nuit est déjà réservée ou fermée.';
            }
        }

        $lignes = [];
        if ($erreurs === []) {
            $prix = DevisController::calculPrix($saisie);
            $lignes = [
                ['Arrivée', $saisie['arrivee']],
                ['Départ', $saisie['depart']],
                ['Prix estimé', $prix],
            ];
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
                    ['Prix du séjour',
                        DevisController::getPrix(
                            $saisie['arrivee'],
                            $saisie['depart'],
                            (int) $saisie['id_bungalow']
                        ),
                    ],
                ] : [],
                'reservable' => $erreurs === [],
            ],
        ]);
    }
}