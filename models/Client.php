<?php
require_once 'models/Database.php';

class Client {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function create($data) {
        $sql = "INSERT INTO clients (first_name, last_name, email, phone, address, registration_date) 
                VALUES (:first_name, :last_name, :email, :phone, :address, :registration_date)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }
    
    public function getAll() {
        $sql = "SELECT c.*, COUNT(o.id) as order_count 
                FROM clients c 
                LEFT JOIN orders o ON c.id = o.client_id 
                GROUP BY c.id 
                ORDER BY c.last_name, c.first_name";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getById($id) {
        $sql = "SELECT * FROM clients WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function update($id, $data) {
        $data[':id'] = $id;
        $sql = "UPDATE clients SET 
                first_name = :first_name, 
                last_name = :last_name, 
                email = :email, 
                phone = :phone, 
                address = :address, 
                registration_date = :registration_date 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }
    
    public function delete($id) {
        $checkSql = "SELECT COUNT(*) FROM orders WHERE client_id = :id";
        $checkStmt = $this->db->prepare($checkSql);
        $checkStmt->execute([':id' => $id]);
        $count = $checkStmt->fetchColumn();
        
        if ($count > 0) {
            return false;
        }
        
        $sql = "DELETE FROM clients WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
    
    public function getClientsWithOrders() {
        $sql = "SELECT c.*, 
                COUNT(o.id) as total_orders,
                SUM(o.total_amount) as total_spent
                FROM clients c 
                LEFT JOIN orders o ON c.id = o.client_id 
                GROUP BY c.id 
                ORDER BY total_spent DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getByEmail($email) {
        $sql = "SELECT * FROM clients WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function getOrderCount($clientId) {
        $sql = "SELECT COUNT(*) as order_count FROM orders WHERE client_id = :client_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':client_id' => $clientId]);
        return $stmt->fetchColumn();
    }
    public function getTotalSpent($clientId) {
        $sql = "SELECT SUM(total_amount) as total_spent FROM orders WHERE client_id = :client_id AND status = 'completed'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':client_id' => $clientId]);
        return $stmt->fetchColumn() ?: 0;
    }
        public function getConnection() {
        return $this->db; 
    }
    public function getFiltered($filters = []) {
        $sql = "SELECT c.*, COUNT(o.id) as order_count, 
                SUM(CASE WHEN o.status = 'completed' THEN o.total_amount ELSE 0 END) as total_spent
                FROM clients c 
                LEFT JOIN orders o ON c.id = o.client_id 
                WHERE 1=1";
        
        $params = [];
        
        // Поиск по имени, фамилии, email
        if (!empty($filters['search'])) {
            $sql .= " AND (c.first_name LIKE :search OR c.last_name LIKE :search OR c.email LIKE :search)";
            $params[':search'] = "%{$filters['search']}%";
        }
        
        // Фильтр по дате регистрации от
        if (!empty($filters['date_from'])) {
            $sql .= " AND c.registration_date >= :date_from";
            $params[':date_from'] = $filters['date_from'];
        }
        
        // Фильтр по дате регистрации до
        if (!empty($filters['date_to'])) {
            $sql .= " AND c.registration_date <= :date_to";
            $params[':date_to'] = $filters['date_to'];
        }
        
        $sql .= " GROUP BY c.id";
        
        // Сортировка
        if (!empty($filters['sort'])) {
            switch ($filters['sort']) {
                case 'name_asc':
                    $sql .= " ORDER BY c.last_name ASC, c.first_name ASC";
                    break;
                case 'name_desc':
                    $sql .= " ORDER BY c.last_name DESC, c.first_name DESC";
                    break;
                case 'date_asc':
                    $sql .= " ORDER BY c.registration_date ASC";
                    break;
                case 'date_desc':
                    $sql .= " ORDER BY c.registration_date DESC";
                    break;
                case 'orders_asc':
                    $sql .= " ORDER BY order_count ASC";
                    break;
                case 'orders_desc':
                    $sql .= " ORDER BY order_count DESC";
                    break;
                default:
                    $sql .= " ORDER BY c.last_name ASC, c.first_name ASC";
            }
        } else {
            $sql .= " ORDER BY c.last_name ASC, c.first_name ASC";
        }
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Ошибка фильтрации клиентов: " . $e->getMessage());
            return [];
        }
    }
}
?>