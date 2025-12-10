<?php
require_once 'models/Database.php';

class Category {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    // CRUD операции
    public function create($data) {
        try {
            $sql = "INSERT INTO categories (name, description) VALUES (:name, :description)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute($data);
        } catch (PDOException $e) {
            error_log("Ошибка создания категории: " . $e->getMessage());
            return false;
        }
    }
    
    public function getAll() {
        try {
            $sql = "SELECT c.*, COUNT(p.id) as product_count 
                    FROM categories c 
                    LEFT JOIN products p ON c.id = p.category_id 
                    GROUP BY c.id 
                    ORDER BY c.name";
            $stmt = $this->db->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Ошибка получения категорий: " . $e->getMessage());
            return [];
        }
    }
    
    public function getById($id) {
        try {
            $sql = "SELECT * FROM categories WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Ошибка получения категории по ID: " . $e->getMessage());
            return null;
        }
    }
    
    public function update($id, $data) {
        try {
            $data[':id'] = $id;
            
            $sql = "UPDATE categories SET name = :name, description = :description WHERE id = :id";
            
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute($data);
            
            if (!$result) {
                $errorInfo = $stmt->errorInfo();
                error_log("Ошибка обновления категории ID {$id}: " . print_r($errorInfo, true));
            } else {
                error_log("Категория ID {$id} успешно обновлена");
            }
            
            return $result;
        } catch (PDOException $e) {
            error_log("Ошибка обновления категории ID {$id}: " . $e->getMessage());
            error_log("Данные: " . print_r($data, true));
            return false;
        }
    }
    
    public function delete($id) {
        try {
            // Проверяем, есть ли товары в этой категории
            $checkSql = "SELECT COUNT(*) FROM products WHERE category_id = :id";
            $checkStmt = $this->db->prepare($checkSql);
            $checkStmt->execute([':id' => $id]);
            $count = $checkStmt->fetchColumn();
            
            if ($count > 0) {
                return false; // Нельзя удалить категорию с товарами
            }
            
            $sql = "DELETE FROM categories WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            error_log("Ошибка удаления категории: " . $e->getMessage());
            return false;
        }
    }
    public function getConnection() {
        return $this->db; 
    }
}
?>