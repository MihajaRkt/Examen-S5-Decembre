<?php
namespace src\models;

use Flight;
use PDO;

class FermetureModel {
 
    private $db;

    public function __construct($db) { 
        $this->db = $db;
    }
}
?>