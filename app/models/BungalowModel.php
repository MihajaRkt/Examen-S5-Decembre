<?php
namespace app\models;

use Flight;
use PDO;

class BungalowModel {
 
    private $db;

    public function __construct($db) { 
        $this->db = $db;
    }
}
?>