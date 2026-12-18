<?php
namespace src\models;

use Flight;
use PDO;

class RemiseModel
{

    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getReservations()
    {
        $stmt = $this->db->prepare("select * from remise");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByNbNuits(int $nuits)
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM remise WHERE nombreNuit <= :nuits ORDER BY nombreNuit DESC LIMIT 1'
        );
        $stmt->execute([':nuits' => $nuits]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByNbSejours(int $sejours)
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM remiseSejour WHERE sejour <= :sejours ORDER BY sejour DESC LIMIT 1'
        );
        $stmt->execute([':sejours' => $sejours]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

}
?>
