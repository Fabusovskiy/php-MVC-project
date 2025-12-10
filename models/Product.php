<?php
require_once 'models/Database.php';

class Product {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    // CREATE
    public function create($data) {
        try {
            $sql = "INSERT INTO products (name, category_id, supplier_id, price, stock_quantity, description) 
                    VALUES (:name, :category_id, :supplier_id, :price, :stock_quantity, :description)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute($data);
        } catch (PDOException $e) {
            error_log("Ошибка создания товара: " . $e->getMessage());
            return false;
        }
    }
    
    // READ (all)
    public function getAll() {
        try {
            $sql = "SELECT p.*, c.name as category_name, s.name as supplier_name 
                    FROM products p 
                    LEFT JOIN categories c ON p.category_id = c.id 
                    LEFT JOIN suppliers s ON p.supplier_id = s.id
                    ORDER BY p.id DESC";
            $stmt = $this->db->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Ошибка получения товаров: " . $e->getMessage());
            return [];
        }
    }
    
    // Фильтрация товаров
    public function getFiltered($filters = []) {
        try {
            $sql = "SELECT p.*, c.name as category_name, s.name as supplier_name 
                    FROM products p 
                    LEFT JOIN categories c ON p.category_id = c.id 
                    LEFT JOIN suppliers s ON p.supplier_id = s.id
                    WHERE 1=1";
            
            $params = [];
            
            // Поиск по названию товара
            if (!empty($filters['search'])) {
                $sql .= " AND p.name LIKE :search";
                $params[':search'] = "%{$filters['search']}%";
            }
            
            // Фильтр по категории
            if (!empty($filters['category_id'])) {
                $sql .= " AND p.category_id = :category_id";
                $params[':category_id'] = $filters['category_id'];
            }
            
            // Фильтр по поставщику
            if (!empty($filters['supplier_id'])) {
                $sql .= " AND p.supplier_id = :supplier_id";
                $params[':supplier_id'] = $filters['supplier_id'];
            }
            
            // Фильтр по наличию
            if (!empty($filters['stock'])) {
                switch ($filters['stock']) {
                    case 'in_stock':
                        $sql .= " AND p.stock_quantity > 0";
                        break;
                    case 'low_stock':
                        $sql .= " AND p.stock_quantity > 0 AND p.stock_quantity <= 10";
                        break;
                    case 'out_of_stock':
                        $sql .= " AND p.stock_quantity = 0";
                        break;
                }
            }
            
            // Сортировка
            if (!empty($filters['sort'])) {
                switch ($filters['sort']) {
                    case 'name_asc':
                        $sql .= " ORDER BY p.name ASC";
                        break;
                    case 'name_desc':
                        $sql .= " ORDER BY p.name DESC";
                        break;
                    case 'price_asc':
                        $sql .= " ORDER BY p.price ASC";
                        break;
                    case 'price_desc':
                        $sql .= " ORDER BY p.price DESC";
                        break;
                    case 'stock_asc':
                        $sql .= " ORDER BY p.stock_quantity ASC";
                        break;
                    case 'stock_desc':
                        $sql .= " ORDER BY p.stock_quantity DESC";
                        break;
                    default:
                        $sql .= " ORDER BY p.id DESC";
                }
            } else {
                $sql .= " ORDER BY p.id DESC";
            }
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Ошибка фильтрации товаров: " . $e->getMessage());
            return [];
        }
    }
    
    // READ (single)
    public function getById($id) {
        try {
            $sql = "SELECT p.*, c.name as category_name, s.name as supplier_name 
                    FROM products p 
                    LEFT JOIN categories c ON p.category_id = c.id 
                    LEFT JOIN suppliers s ON p.supplier_id = s.id 
                    WHERE p.id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Ошибка получения товара по ID: " . $e->getMessage());
            return null;
        }
    }
    
    // UPDATE
    public function update($id, $data) {
        try {
            $data[':id'] = $id;
            
            if (!isset($data[':description'])) {
                $data[':description'] = '';
            }
            
            $sql = "UPDATE products SET 
                    name = :name, 
                    category_id = :category_id, 
                    supplier_id = :supplier_id, 
                    price = :price, 
                    stock_quantity = :stock_quantity,
                    description = :description
                    WHERE id = :id";
            
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute($data);
            
            if (!$result) {
                $errorInfo = $stmt->errorInfo();
                error_log("Ошибка обновления товара ID {$id}: " . print_r($errorInfo, true));
            } else {
                error_log("Товар ID {$id} успешно обновлен");
            }
            
            return $result;
        } catch (PDOException $e) {
            error_log("Ошибка обновления товара ID {$id}: " . $e->getMessage());
            error_log("Данные: " . print_r($data, true));
            return false;
        }
    }
    
    // DELETE
    public function delete($id) {
        try {
            $sql = "DELETE FROM products WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            error_log("Ошибка удаления товара: " . $e->getMessage());
            return false;
        }
    }
    
    public function getBySupplier($supplierId) {
        $sql = "SELECT p.*, c.name as category_name, s.name as supplier_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                LEFT JOIN suppliers s ON p.supplier_id = s.id 
                WHERE p.supplier_id = :supplier_id 
                ORDER BY p.name";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':supplier_id' => $supplierId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getByCategory($categoryId) {
        $sql = "SELECT p.*, c.name as category_name, s.name as supplier_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                LEFT JOIN suppliers s ON p.supplier_id = s.id 
                WHERE p.category_id = :category_id 
                ORDER BY p.name";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':category_id' => $categoryId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getCountBySupplier($supplierId) {
        $sql = "SELECT COUNT(*) as product_count FROM products WHERE supplier_id = :supplier_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':supplier_id' => $supplierId]);
        return $stmt->fetchColumn();
    }
    
    public function getConnection() {
        return $this->db; 
    }
}
?>