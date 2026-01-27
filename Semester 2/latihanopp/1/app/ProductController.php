<?php
require_once "Database.php";

class ProductController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getProduct() {
        $results = mysqli_query($this->db, "SELECT * FROM Products");
        $products = [];
        
        while ($product = mysqli_fetch_assoc($results)) {
            $products[] = $product;
        }
        
        return $products;
    }
}
?>
