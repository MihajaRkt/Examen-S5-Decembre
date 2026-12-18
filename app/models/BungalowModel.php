<?php

namespace app\models;

use Flight;
use PDO;

class BungalowModel
{

    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function find($id)
    {
        $stmt = $this->db->prepare(
            'SELECT id, nom, capacite, prix_base FROM bungalow WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
