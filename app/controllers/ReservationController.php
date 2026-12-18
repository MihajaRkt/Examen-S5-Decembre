<?php
namespace app\controllers;

use app\models\ReservationModel;
use Flight;
use Bungalows\Dates;
use Bungalows\Base;

class ReservationController
{

    public function getReservations()
    {
        $reservations = new ReservationModel(Base::ouvrir());
        $vs = $reservations->getReservations();
        return $vs;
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
}