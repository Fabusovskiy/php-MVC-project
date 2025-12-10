<?php
require_once 'models/Client.php';
require_once 'models/Order.php';

class ClientController {
    private $clientModel;
    private $orderModel;
    
    public function __construct() {
        $this->clientModel = new Client();
        $this->orderModel = new Order();
    }
    
    public function index() {
        $filters = [
            'search' => $_GET['search'] ?? '',
            'date_from' => $_GET['date_from'] ?? '',
            'date_to' => $_GET['date_to'] ?? '',
            'sort' => $_GET['sort'] ?? ''
        ];
        
        $clients = $this->clientModel->getFiltered($filters);
        require 'views/clients/index.php';
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                ':first_name' => $_POST['first_name'],
                ':last_name' => $_POST['last_name'],
                ':email' => $_POST['email'],
                ':phone' => $_POST['phone'],
                ':address' => $_POST['address'],
                ':registration_date' => date('Y-m-d')
            ];
            
            if ($this->clientModel->create($data)) {
                header('Location: /index.php?controller=client&action=index&success=1');
                exit();
            }
        }
        require 'views/clients/create.php';
    }
    
public function edit($id) {
    // Всегда получаем клиента для отображения в форме
    $client = $this->clientModel->getById($id);
    
    if (!$client) {
        header('Location: /index.php?controller=client&action=index&error=not_found');
        exit();
    }
    
    // Если это POST-запрос (отправка формы) - ОБРАБОТКА ДАННЫХ
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Получаем данные из формы
        $data = [
            ':first_name' => $_POST['first_name'] ?? '',
            ':last_name' => $_POST['last_name'] ?? '',
            ':email' => $_POST['email'] ?? '',
            ':phone' => $_POST['phone'] ?? '',
            ':address' => $_POST['address'] ?? '',
            ':registration_date' => $_POST['registration_date'] ?? ''
        ];
        
        // ВАЖНО: Добавляем ID клиента в данные
        $data[':id'] = $id;
        
        $errors = $this->validateClientData($data);
        
        if (empty($errors)) {
            // Обновляем данные клиента
            if ($this->clientModel->update($id, $data)) {
                // Успешное обновление
                header('Location: /index.php?controller=client&action=index&success=updated');
                exit();
            } else {
                $errors[] = 'Ошибка базы данных при обновлении';
            }
        }
        
        // Если есть ошибки - обновляем данные клиента из формы для повторного отображения
        if (!empty($errors)) {
            $client['first_name'] = $_POST['first_name'] ?? '';
            $client['last_name'] = $_POST['last_name'] ?? '';
            $client['email'] = $_POST['email'] ?? '';
            $client['phone'] = $_POST['phone'] ?? '';
            $client['address'] = $_POST['address'] ?? '';
            $client['registration_date'] = $_POST['registration_date'] ?? '';
        }
        
        // Передаем ошибки в представление
        require 'views/clients/edit.php';
        return;
    }
    
    // Если это GET-запрос - просто показываем форму
    require 'views/clients/edit.php';
}

private function validateClientData($data) {
    $errors = [];
    
    if (empty($data[':first_name']) || trim($data[':first_name']) === '') {
        $errors[] = 'Имя обязательно для заполнения';
    }
    
    if (empty($data[':last_name']) || trim($data[':last_name']) === '') {
        $errors[] = 'Фамилия обязательна для заполнения';
    }
    
    if (!empty($data[':email']) && !filter_var($data[':email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Некорректный email адрес';
    }
    
    if (empty($data[':registration_date'])) {
        $errors[] = 'Дата регистрации обязательна';
    }
    
    return $errors;
}
    
    public function delete($id) {
        if ($this->clientModel->delete($id)) {
            header('Location: /index.php?controller=client&action=index&success=1');
        } else {
            header('Location: /index.php?controller=client&action=index&error=1');
        }
        exit();
    }
    public function show($id) {
        $client = $this->clientModel->getById($id);
        $orders = $this->orderModel->getOrdersByClient($id);
        require 'views/clients/show.php';
    }
    
    public function report() {
        $clients = $this->clientModel->getClientsWithOrders();
        require 'views/clients/report.php';
    }
    public function update($id) {
    $this->edit($id);
    }
}
?>