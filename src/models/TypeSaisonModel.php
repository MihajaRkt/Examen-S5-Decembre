<?php

namespace src\models;

use Flight;
use PDO;

class TypeSaisonModel
{

    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, libelle, valeur FROM type_saison WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByLibelle(string $libelle): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, libelle, valeur FROM type_saison WHERE libelle = :libelle'
        );
        $stmt->execute([':libelle' => $libelle]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

}
