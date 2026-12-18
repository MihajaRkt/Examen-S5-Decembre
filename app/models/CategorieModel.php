<?php
namespace app\models;

use Flight;
use PDO;

class CategorieModel {
 
    private $db;

    public function __construct($db) { 
        $this->db = $db;
    }
    
    public function getCategories() {
        $stmt = $this->db->prepare("select * from categorie");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}
?>