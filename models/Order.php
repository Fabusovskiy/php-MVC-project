<?php
require_once 'models/Database.php';

class Order {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function create($data) {
        // Создаем заказ
        $sql = "INSERT INTO orders (client_id, status, total_amount) 
                VALUES (:client_id, :status, :total_amount)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':client_id' => $data['client_id'],
            ':status' => $data['status'],
            ':total_amount' => $data['total_amount']
        ]);
        
        $orderId = $this->db->lastInsertId();
        
        // Добавляем товары в заказ
        foreach ($data['items'] as $item) {
            $this->addOrderItem($orderId, $item);
            
            // Обновляем количество товара на складе
            $this->updateProductStock($item['product_id'], -$item['quantity']);
        }
        
        return $orderId;
    }
    
    private function addOrderItem($orderId, $item) {
        $sql = "INSERT INTO order_items (order_id, product_id, quantity, price_at_time) 
                VALUES (:order_id, :product_id, :quantity, :price_at_time)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':order_id' => $orderId,
            ':product_id' => $item['product_id'],
            ':quantity' => $item['quantity'],
            ':price_at_time' => $item['price']
        ]);
    }
    
    private function updateProductStock($productId, $quantity) {
        $sql = "UPDATE products SET stock_quantity = stock_quantity + :quantity WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $productId,
            ':quantity' => $quantity
        ]);
    }
    
    public function getAll() {
        $sql = "SELECT o.*, 
                c.first_name, c.last_name,
                COUNT(oi.id) as items_count
                FROM orders o 
                LEFT JOIN clients c ON o.client_id = c.id 
                LEFT JOIN order_items oi ON o.id = oi.order_id 
                GROUP BY o.id 
                ORDER BY o.order_date DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
public function getById($id) {
    // Получаем основную информацию о заказе
    $sql = "SELECT o.*, 
            c.first_name, c.last_name, c.email, c.phone, c.address
            FROM orders o 
            LEFT JOIN clients c ON o.client_id = c.id 
            WHERE o.id = :id";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([':id' => $id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($order) {
        // Получаем товары в заказе
        $order['items'] = $this->getOrderItems($id);
        
        // Инициализируем поля, если они могут быть NULL
        $order['email'] = $order['email'] ?? '';
        $order['phone'] = $order['phone'] ?? '';
        $order['address'] = $order['address'] ?? '';
        $order['status'] = $order['status'] ?? 'pending'; // значение по умолчанию
        $order['total_amount'] = $order['total_amount'] ?? 0;
    }
    
    return $order;
}
    
    public function getOrderItems($orderId) {
        $sql = "SELECT oi.*, 
                p.name as product_name, p.price as current_price
                FROM order_items oi 
                LEFT JOIN products p ON oi.product_id = p.id 
                WHERE oi.order_id = :order_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':order_id' => $orderId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function update($id, $data) {
        $sql = "UPDATE orders SET 
                status = :status,
                total_amount = :total_amount 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':status' => $data['status'],
            ':total_amount' => $data['total_amount']
        ]);
    }
    
    public function delete($id) {
        // Сначала получаем товары из заказа для восстановления склада
        $items = $this->getOrderItems($id);
        foreach ($items as $item) {
            $this->updateProductStock($item['product_id'], $item['quantity']);
        }
        
        // Удаляем order_items (каскадно)
        // Удаляем заказ
        $sql = "DELETE FROM orders WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
    
    public function updateStatus($id, $status) {
        $sql = "UPDATE orders SET status = :status WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':status' => $status
        ]);
    }
    
    public function getStatistics() {
        $sql = "SELECT 
                COUNT(*) as total_orders,
                SUM(total_amount) as total_revenue,
                AVG(total_amount) as avg_order_value,
                MIN(order_date) as first_order_date,
                MAX(order_date) as last_order_date
                FROM orders";
        $stmt = $this->db->query($sql);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function getOrdersByClient($clientId) {
        $sql = "SELECT o.*, 
                COUNT(oi.id) as items_count
                FROM orders o 
                LEFT JOIN order_items oi ON o.id = oi.order_id 
                WHERE o.client_id = :client_id 
                GROUP BY o.id 
                ORDER BY o.order_date DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':client_id' => $clientId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Добавить метод для подсчета заказов клиента
    public function countByClient($clientId) {
        $sql = "SELECT COUNT(*) FROM orders WHERE client_id = :client_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':client_id' => $clientId]);
        return $stmt->fetchColumn();
    }
        public function getConnection() {
        return $this->db; 
    }
    public function getFiltered($filters = []) {
        $sql = "SELECT o.*, 
                c.first_name, c.last_name, c.email, c.phone,
                COUNT(oi.id) as items_count
                FROM orders o 
                LEFT JOIN clients c ON o.client_id = c.id 
                LEFT JOIN order_items oi ON o.id = oi.order_id 
                WHERE 1=1";
        
        $params = [];
        
        // Фильтр по статусу
        if (!empty($filters['status'])) {
            $sql .= " AND o.status = :status";
            $params[':status'] = $filters['status'];
        }
        
        // Фильтр по дате от
        if (!empty($filters['date_from'])) {
            $sql .= " AND DATE(o.order_date) >= :date_from";
            $params[':date_from'] = $filters['date_from'];
        }
        
        // Фильтр по дате до
        if (!empty($filters['date_to'])) {
            $sql .= " AND DATE(o.order_date) <= :date_to";
            $params[':date_to'] = $filters['date_to'];
        }
        
        // Фильтр по клиенту
        if (!empty($filters['client_id'])) {
            $sql .= " AND o.client_id = :client_id";
            $params[':client_id'] = $filters['client_id'];
        }
        
        $sql .= " GROUP BY o.id";
        
        // Сортировка
        if (!empty($filters['sort'])) {
            switch ($filters['sort']) {
                case 'date_desc':
                    $sql .= " ORDER BY o.order_date DESC";
                    break;
                case 'date_asc':
                    $sql .= " ORDER BY o.order_date ASC";
                    break;
                case 'amount_desc':
                    $sql .= " ORDER BY o.total_amount DESC";
                    break;
                case 'amount_asc':
                    $sql .= " ORDER BY o.total_amount ASC";
                    break;
                default:
                    $sql .= " ORDER BY o.order_date DESC";
            }
        } else {
            $sql .= " ORDER BY o.order_date DESC";
        }
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Ошибка фильтрации заказов: " . $e->getMessage());
            return [];
        }
    }
}
?>