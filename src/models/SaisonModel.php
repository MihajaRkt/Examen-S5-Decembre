<?php

namespace src\models;

use Flight;
use PDO;

class SaisonModel
{

    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT s.id, s.id_type, s.date_debut, s.date_fin,
                    t.libelle, t.valeur
             FROM saison s
             JOIN type_saison t ON t.id = s.id_type
             WHERE s.id = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /** @return array<int, array<string, mixed>> */
    public function findByType(int $idType): array
    {
        $stmt = $this->db->prepare(
            'SELECT id, id_type, date_debut, date_fin FROM saison WHERE id_type = :id_type'
        );
        $stmt->execute([':id_type' => $idType]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPrixParDate(string $date): ?int
    {
        $stmt = $this->db->prepare(
            'SELECT CAST(t.valeur * 100 AS INTEGER) AS pourcentage
             FROM saison s
             JOIN type_saison t ON t.id = s.id_type
             WHERE :jour BETWEEN s.date_debut AND s.date_fin
             LIMIT 1'
        );
        $stmt->execute([':jour' => substr($date, 5, 5)]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row === false ? null : (int) $row['pourcentage'];
    }
}
