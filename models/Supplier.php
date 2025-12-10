<?php
require_once 'models/Database.php';

class Supplier {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
public function create($data) {
    try {
        // Проверяем, есть ли address в данных
        if (!isset($data[':address'])) {
            $data[':address'] = null;
        }
        
        $sql = "INSERT INTO suppliers (name, contact_person, phone, email, address) 
                VALUES (:name, :contact_person, :phone, :email, :address)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    } catch (PDOException $e) {
        // Записываем ошибку в лог
        error_log("Ошибка создания поставщика: " . $e->getMessage());
        return false;
    }
}    
    public function getAll() {
        try {
            $sql = "SELECT s.*, COUNT(p.id) as product_count 
                    FROM suppliers s 
                    LEFT JOIN products p ON s.id = p.supplier_id 
                    GROUP BY s.id 
                    ORDER BY s.name";
            $stmt = $this->db->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Ошибка получения поставщиков: " . $e->getMessage());
            return [];
        }
    }
    
    public function getById($id) {
        try {
            $sql = "SELECT * FROM suppliers WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Ошибка получения поставщика по ID: " . $e->getMessage());
            return null;
        }
    }
    
public function update($id, $data) {
    try {
        $data[':id'] = $id;
        
        // УБИРАЕМ удаление address - НЕ НУЖНО
        // if (isset($data[':address'])) {
        //     unset($data[':address']);
        // }
        
        // Добавляем address в SQL-запрос
        $sql = "UPDATE suppliers SET 
                name = :name, 
                contact_person = :contact_person, 
                phone = :phone, 
                email = :email,
                address = :address 
                WHERE id = :id";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    } catch (PDOException $e) {
        error_log("Ошибка обновления поставщика ID {$id}: " . $e->getMessage());
        return false;
    }
}    
    public function delete($id) {
        try {
            // Проверяем, есть ли связанные товары
            $checkSql = "SELECT COUNT(*) FROM products WHERE supplier_id = :id";
            $checkStmt = $this->db->prepare($checkSql);
            $checkStmt->execute([':id' => $id]);
            $count = $checkStmt->fetchColumn();
            
            if ($count > 0) {
                return false; // Нельзя удалить поставщика с товарами
            }
            
            $sql = "DELETE FROM suppliers WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            error_log("Ошибка удаления поставщика: " . $e->getMessage());
            return false;
        }
    }
    
    public function getByEmail($email) {
        try {
            $sql = "SELECT * FROM suppliers WHERE email = :email";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':email' => $email]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Ошибка получения поставщика по email: " . $e->getMessage());
            return null;
        }
    }
        public function getConnection() {
        return $this->db; 
    }
        public function search($keyword) {
        try {
            $sql = "SELECT s.*, COUNT(p.id) as product_count 
                    FROM suppliers s 
                    LEFT JOIN products p ON s.id = p.supplier_id 
                    WHERE s.name LIKE :keyword 
                       OR s.contact_person LIKE :keyword 
                       OR s.email LIKE :keyword 
                       OR s.phone LIKE :keyword
                    GROUP BY s.id 
                    ORDER BY s.name";
            
            $stmt = $this->db->prepare($sql);
            $keyword = "%{$keyword}%";
            $stmt->execute([':keyword' => $keyword]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Ошибка поиска поставщиков: " . $e->getMessage());
            return [];
        }
    }
}
?>