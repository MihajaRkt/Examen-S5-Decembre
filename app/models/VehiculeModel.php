<?php
namespace app\models;

use Flight;
use PDO;

class VehiculeModel {
 
    private $db;

    public function __construct($db) { 
        $this->db = $db;
    }
    
    public function create(string $nom, int $categorie, int $marque): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO vehicule (nom, categorie, marque) VALUES (:nom, :categorie, :marque)'
        );
        $stmt->execute([
            ':nom' => $nom,
            ':categorie' => $categorie,
            ':marque' => $marque,
        ]);

        return (int) $this->db->lastInsertId();
    }

}
?>
