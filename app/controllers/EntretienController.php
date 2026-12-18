<?php

namespace app\controllers;

use app\models\CategorieModel;
use app\models\EntretienModel;
use app\models\MarqueModel;
use app\models\TypeEntretienModel;
use app\models\VehiculeModel;
use FilesystemIterator;
use Flight;
use Throwable;

class EntretienController
{
    public function getAll()
    {
        $livreurs = new EntretienModel(Flight::db());
        $vs = $livreurs->getEntretiens();

        Flight::render('entretien/list', ['liste' => $vs]);
    }

    public function form()
    {
        $marques = new MarqueModel(Flight::db());
        $type = new TypeEntretienModel(Flight::db());
        $categorie = new CategorieModel(Flight::db());

        Flight::render('entretien/form', [
            'marques' => $marques->getAll(),
            'types' => $type->getAll(),
            'categories' => $categorie->getCategories(),
        ]);
    }

    public function find($id)
    {
        $e = new EntretienModel(Flight::db());

        Flight::render('entretien/fiche', [
            'entretien' => $e->getEntretienId($id),
        ]);
    }

    public function create()
    {
        $request = Flight::request();
        $data = $request->data;

        $values = [
            'nom' => trim((string) ($data->nom ?? '')),
            'marque' => (string) ($data->marque ?? ''),
            'categorie' => (string) ($data->categorie ?? ''),
            'dateEntretien' => (string) ($data->dateEntretien ?? ''),
            'typeEntretien' => (string) ($data->typeEntretien ?? ''),
        ];
        $errors = $this->validate($values);

        if ($errors !== []) {
            $this->renderForm($values, $errors);
            return;
        }

        $db = Flight::db();

        try {
            $db->beginTransaction();

            $vehicule = new VehiculeModel($db);
            $vehiculeId = $vehicule->create($values['nom'], (int) $values['categorie'], (int) $values['marque']);

            $entretien = new EntretienModel($db);
            $entretien->create($vehiculeId, $values['dateEntretien'], (int) $values['typeEntretien']);

            $db->commit();
            Flight::redirect('/entretiens');
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            $this->renderForm($values, [
                '_global' => "L'enregistrement a échoué. Veuillez réessayer.",
            ]);
        }
    }

    private function validate(array $values): array
    {
        $errors = [];

        if ($values['nom'] === '') {
            $errors['nom'] = 'Le nom du véhicule est obligatoire.';
        }
        if (filter_var($values['marque'], FILTER_VALIDATE_INT) === false || (int) $values['marque'] < 1) {
            $errors['marque'] = 'Veuillez sélectionner une marque.';
        }
        if (filter_var($values['categorie'], FILTER_VALIDATE_INT) === false || (int) $values['categorie'] < 1) {
            $errors['categorie'] = 'Veuillez sélectionner une catégorie.';
        }
        if ($values['dateEntretien'] === '') {
            $errors['dateEntretien'] = "La date d'entretien est obligatoire.";
        }
        if (filter_var($values['typeEntretien'], FILTER_VALIDATE_INT) === false || (int) $values['typeEntretien'] < 1) {
            $errors['typeEntretien'] = "Veuillez sélectionner un type d'entretien.";
        }

        return $errors;
    }

    private function renderForm(array $values = [], array $errors = []): void
    {
        $marques = new MarqueModel(Flight::db());
        $type = new TypeEntretienModel(Flight::db());
        $categorie = new CategorieModel(Flight::db());

        Flight::render('entretien/form', [
            'marques' => $marques->getAll(),
            'types' => $type->getAll(),
            'categories' => $categorie->getCategories(),
            'values' => $values,
            'errors' => $errors,
        ]);
    }
}
