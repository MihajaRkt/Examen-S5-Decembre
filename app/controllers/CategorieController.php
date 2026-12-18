<?php
namespace app\controllers;

use app\models\CategorieModel;
use Flight;

class CategorieController {

    public function getCategories() {
        $livreurs=new CategorieModel(Flight::db());
        $vs = $livreurs->getCategories();
        return $vs;
    }

}