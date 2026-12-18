<?php
namespace app\models;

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
}
?>