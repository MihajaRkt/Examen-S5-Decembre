<?php
namespace app\controllers;

use app\models\ZoneModel;
use Flight;

class ZoneController {
    public function getZone() {
        $Zone=new ZoneModel(Flight::db());
        $vs = $Zone->getZone();
        return $vs;
    }
}