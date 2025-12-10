<?php
require_once 'models/Product.php';
require_once 'models/Client.php';
require_once 'models/Order.php';

class SearchController {
    private $productModel;
    private $clientModel;
    private $orderModel;
    
    public function __construct() {
        $this->productModel = new Product();
        $this->clientModel = new Client();
        $this->orderModel = new Order();
    }
    
    public function index() {
        $query = $_GET['q'] ?? '';
        $type = $_GET['type'] ?? 'all';
        
        $results = [];
        
        if (!empty($query)) {
            switch ($type) {
                case 'products':
                    $results = $this->searchProducts($query);
                    break;
                case 'clients':
                    $results = $this->searchClients($query);
                    break;
                case 'orders':
                    $results = $this->searchOrders($query);
                    break;
                default:
                    $results = [
                        'products' => $this->searchProducts($query),
                        'clients' => $this->searchClients($query),
                        'orders' => $this->searchOrders($query)
                    ];
            }
        }
        
        require 'views/search/index.php';
    }
    
    private function searchProducts($query) {
        $sql = "SELECT p.*, c.name as category_name, s.name as supplier_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                LEFT JOIN suppliers s ON p.supplier_id = s.id 
                WHERE p.name LIKE :query 
                OR p.id LIKE :query 
                OR c.name LIKE :query 
                OR s.name LIKE :query";
        
        $stmt = $this->productModel->getConnection()->prepare($sql);
        $stmt->execute([':query' => "%$query%"]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    private function searchClients($query) {
        $sql = "SELECT * FROM clients 
                WHERE first_name LIKE :query 
                OR last_name LIKE :query 
                OR email LIKE :query 
                OR phone LIKE :query 
                OR CONCAT(first_name, ' ', last_name) LIKE :query";
        
        $stmt = $this->clientModel->getConnection()->prepare($sql);
        $stmt->execute([':query' => "%$query%"]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    private function searchOrders($query) {
        $sql = "SELECT o.*, c.first_name, c.last_name 
                FROM orders o 
                LEFT JOIN clients c ON o.client_id = c.id 
                WHERE o.id LIKE :query 
                OR o.status LIKE :query 
                OR c.first_name LIKE :query 
                OR c.last_name LIKE :query";
        
        $stmt = $this->orderModel->getConnection()->prepare($sql);
        $stmt->execute([':query' => "%$query%"]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>