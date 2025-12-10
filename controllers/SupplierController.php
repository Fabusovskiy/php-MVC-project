<?php
require_once 'models/Supplier.php';
require_once 'models/Product.php';

class SupplierController {
    private $supplierModel;
    private $productModel;
    
    public function __construct() {
        $this->supplierModel = new Supplier();
        $this->productModel = new Product();
    }
    
    public function index() {
        $search = $_GET['search'] ?? '';
        
        if (!empty($search)) {
            $suppliers = $this->supplierModel->search($search);
        } else {
            $suppliers = $this->supplierModel->getAll();
        }
        
        require 'views/suppliers/index.php';
    }
    
    public function create() {
        $errors = [];
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                ':name' => trim($_POST['name'] ?? ''),
                ':contact_person' => trim($_POST['contact_person'] ?? ''),
                ':phone' => trim($_POST['phone'] ?? ''),
                ':email' => trim($_POST['email'] ?? '')
            ];
            
            // Валидация
            if (empty($data[':name'])) {
                $errors[] = 'Название компании обязательно';
            }
            
            if (!empty($data[':email']) && !filter_var($data[':email'], FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Некорректный email адрес';
            }
            
            if (empty($errors)) {
                if ($this->supplierModel->create($data)) {
                    header('Location: /index.php?controller=supplier&action=index&success=1');
                    exit();
                } else {
                    $errors[] = 'Ошибка при создании поставщика';
                }
            }
        }
        
        require 'views/suppliers/create.php';
    }
    
    public function edit($id) {
        $errors = [];
        
        $supplier = $this->supplierModel->getById($id);
        
        if (!$supplier) {
            header('Location: /index.php?controller=supplier&action=index&error=not_found');
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                ':name' => trim($_POST['name'] ?? ''),
                ':contact_person' => trim($_POST['contact_person'] ?? ''),
                ':phone' => trim($_POST['phone'] ?? ''),
                ':email' => trim($_POST['email'] ?? ''),
                ':address' => trim($_POST['address'] ?? '')
            ];
            
            // Валидация
            if (empty($data[':name'])) {
                $errors[] = 'Название компании обязательно';
            }
            
            if (!empty($data[':email']) && !filter_var($data[':email'], FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Некорректный email адрес';
            }
            
            if (empty($errors)) {
                if ($this->supplierModel->update($id, $data)) {
                    header('Location: /index.php?controller=supplier&action=index&success=1');
                    exit();
                } else {
                    $errors[] = 'Ошибка при обновлении поставщика. Проверьте данные и попробуйте снова.';
                }
            }
        }
        
        require 'views/suppliers/edit.php';
    }
    
    public function delete($id) {
        if ($this->supplierModel->delete($id)) {
            header('Location: /index.php?controller=supplier&action=index&success=1');
        } else {
            header('Location: /index.php?controller=supplier&action=index&error=1');
        }
        exit();
    }
    
    public function show($id) {
        $supplier = $this->supplierModel->getById($id);
        if (!$supplier) {
            header('Location: /index.php?controller=supplier&action=index&error=1');
            exit();
        }
        $products = $this->productModel->getBySupplier($id);
        require 'views/suppliers/show.php';
    }
}
?>