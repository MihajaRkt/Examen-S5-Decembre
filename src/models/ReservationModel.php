<?php
namespace src\models;

use Flight;
use PDO;

class ReservationModel {
 
    private $db;

    public function __construct($db) { 
        $this->db = $db;
    }

    public function getReservations() {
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
}
?>