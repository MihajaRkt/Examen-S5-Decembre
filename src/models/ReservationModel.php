<?php
namespace src\models;

use Flight;
use PDO;

class ReservationModel
{

    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getReservations()
    {
        $stmt = $this->db->prepare("select * from reservation");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getFermetures(): array
    {
        $stmt = $this->db->prepare(
            'SELECT id_bungalow, debut AS arrivee, fin AS depart FROM fermeture'
        );
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findReservationsTermine(string $dateJour, string $email): array
    {
        $stmt = $this->db->prepare(
            'SELECT r.*, b.nom AS bungalow
         FROM reservation r
         JOIN bungalow b ON b.id = r.id_bungalow
         WHERE r.depart < :date_jour AND r.email = :email
         ORDER BY r.depart DESC, r.id DESC'
        );
        $stmt->execute([':date_jour' => $dateJour, ':email' => $email]);
        return $stmt->fetchAll();
    }

}
?>