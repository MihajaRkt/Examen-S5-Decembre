<?php
namespace app\controllers;

use app\controllers\CategorieController;

use Flight;

class InterfaceController {

    public function getAll()
    {
        $livreur = new CategorieController();
        $ll = $livreur->getCategories();

        Flight::render('index', ['listeCategories' => $ll]);
    }
}