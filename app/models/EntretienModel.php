<?php

namespace app\models;

use Flight;
use PDO;

class EntretienModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getEntretiens()
    {
        $stmt = $this->db->prepare(
            'SELECT ev.id, ev.dateEntretien, v.nom, s.libelle AS statut, t.libelle AS type
             FROM entretienVehicule ev
             JOIN vehicule v ON v.id = ev.vehicule
             LEFT JOIN statutEntretien s ON s.id = ev.statutEntretien
             LEFT JOIN typeEntretien t ON t.id = ev.typeEntretien
             ORDER BY ev.dateEntretien DESC, ev.id DESC'
        );
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getEntretienId(int $id)
    {
        $stmt = $this->db->prepare(
            'SELECT ev.id, ev.dateEntretien, v.nom, c.libelle AS categorie,
                    m.libelle AS marque, s.libelle AS statut, t.libelle AS type
             FROM entretienVehicule ev
             JOIN vehicule v ON v.id = ev.vehicule
             LEFT JOIN categorie c ON c.id = v.categorie
             LEFT JOIN marque m ON m.id = v.marque
             LEFT JOIN statutEntretien s ON s.id = ev.statutEntretien
             LEFT JOIN typeEntretien t ON t.id = ev.typeEntretien
             WHERE ev.id = :id'
        );
        $stmt->execute([
            ':id' => $id
        ]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row === false ? null : $row;
    }

    public function create(int $vehicule, string $dateEntretien, int $typeEntretien, int $statutEntretien = 1): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO entretienVehicule (vehicule, dateEntretien, typeEntretien, statutEntretien)
             VALUES (:vehicule, :dateEntretien, :typeEntretien, :statutEntretien)'
        );
        $stmt->execute([
            ':vehicule' => $vehicule,
            ':dateEntretien' => $dateEntretien,
            ':typeEntretien' => $typeEntretien,
            ':statutEntretien' => $statutEntretien,
        ]);

        return (int) $this->db->lastInsertId();
    }
}
