<?php
require_once 'models/Order.php';
require_once 'models/Client.php';
require_once 'models/Product.php';

class OrderController {
    private $orderModel;
    private $clientModel;
    private $productModel;
    
    public function __construct() {
        $this->orderModel = new Order();
        $this->clientModel = new Client();
        $this->productModel = new Product();
    }
    
    public function index() {
        $filters = [
            'status' => $_GET['status'] ?? '',
            'date_from' => $_GET['date_from'] ?? '',
            'date_to' => $_GET['date_to'] ?? '',
            'client_id' => $_GET['client_id'] ?? '',
            'sort' => $_GET['sort'] ?? ''
        ];
        
        $orders = $this->orderModel->getFiltered($filters);
        $clients = $this->clientModel->getAll();
        $statistics = $this->orderModel->getStatistics();
        
        require 'views/orders/index.php';
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Рассчитываем общую сумму
            $totalAmount = 0;
            $items = [];
            
            foreach ($_POST['items'] as $item) {
                if (!empty($item['product_id']) && $item['quantity'] > 0) {
                    $product = $this->productModel->getById($item['product_id']);
                    if ($product && $product['stock_quantity'] >= $item['quantity']) {
                        $itemTotal = $product['price'] * $item['quantity'];
                        $totalAmount += $itemTotal;
                        
                        $items[] = [
                            'product_id' => $item['product_id'],
                            'quantity' => $item['quantity'],
                            'price' => $product['price']
                        ];
                    }
                }
            }
            
            if (empty($items)) {
                $error = "Невозможно создать заказ без товаров";
                require 'views/orders/create.php';
                return;
            }
            
            $data = [
                'client_id' => $_POST['client_id'],
                'status' => 'pending',
                'total_amount' => $totalAmount,
                'items' => $items
            ];
            
            $orderId = $this->orderModel->create($data);
            
            if ($orderId) {
                header("Location: /index.php?controller=order&action=show&id=$orderId&success=1");
                exit();
            }
        }
        
        $clients = $this->clientModel->getAll();
        $products = $this->productModel->getAll();
        require 'views/orders/create.php';
    }
    
    public function show($id) {
        $order = $this->orderModel->getById($id);
        if (!$order) {
            header('Location: /index.php?controller=order&action=index&error=1');
            exit();
        }
        require 'views/orders/show.php';
    }
    
public function edit($id) {
    // Всегда получаем заказ для отображения в форме
    $order = $this->orderModel->getById($id);
    
    if (!$order) {
        header('Location: /index.php?controller=order&action=index&error=not_found');
        exit();
    }
    
    // Если это POST-запрос (отправка формы)
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Получаем и валидируем данные
        $status = $_POST['status'] ?? '';
        $total_amount = $_POST['total_amount'] ?? 0;
        
        $errors = [];
        
        // Валидация статуса
        $valid_statuses = ['pending', 'processing', 'completed', 'cancelled'];
        if (!in_array($status, $valid_statuses)) {
            $errors[] = 'Неверный статус заказа';
        }
        
        // Валидация суммы
        if (!is_numeric($total_amount) || $total_amount < 0) {
            $errors[] = 'Сумма заказа должна быть числом больше или равным 0';
        }
        
        // Если ошибок нет - обновляем
        if (empty($errors)) {
            $data = [
                'status' => $status,
                'total_amount' => (float)$total_amount
            ];
            
            if ($this->orderModel->update($id, $data)) {
                header("Location: /index.php?controller=order&action=show&id=$id&success=updated");
                exit();
            } else {
                $errors[] = 'Ошибка базы данных при обновлении заказа';
            }
        }
        
        // Если есть ошибки - обновляем данные заказа из формы
        if (!empty($errors)) {
            $order['status'] = $status;
            $order['total_amount'] = $total_amount;
        }
        
        // Передаем ошибки в представление
        require 'views/orders/edit.php';
        return;
    }
    
    // Если это GET-запрос - просто показываем форму
    require 'views/orders/edit.php';
}
    
    public function delete($id) {
        if ($this->orderModel->delete($id)) {
            header('Location: /index.php?controller=order&action=index&success=1');
        } else {
            header('Location: /index.php?controller=order&action=index&error=1');
        }
        exit();
    }
    
    public function updateStatus($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $status = $_POST['status'];
            if ($this->orderModel->updateStatus($id, $status)) {
                header("Location: /index.php?controller=order&action=show&id=$id&success=1");
                exit();
            }
        }
    }
    
    public function report() {
        $statistics = $this->orderModel->getStatistics();
        $orders = $this->orderModel->getAll();
        require 'views/orders/report.php';
    }
}
?>