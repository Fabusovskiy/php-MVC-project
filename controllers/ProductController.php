<?php
require_once 'models/Product.php';
require_once 'models/Category.php';
require_once 'models/Supplier.php';

class ProductController {
    private $productModel;
    private $categoryModel;
    private $supplierModel;
    
    public function __construct() {
        $this->productModel = new Product();
        $this->categoryModel = new Category();
        $this->supplierModel = new Supplier();
    }
    
    public function index() {
        $filters = [
            'search' => $_GET['search'] ?? '',
            'category_id' => $_GET['category_id'] ?? '',
            'supplier_id' => $_GET['supplier_id'] ?? '',
            'stock' => $_GET['stock'] ?? '',
            'sort' => $_GET['sort'] ?? ''
        ];
        
        if (!empty($filters['search']) || !empty($filters['category_id']) || 
            !empty($filters['supplier_id']) || !empty($filters['stock']) || !empty($filters['sort'])) {
            $products = $this->productModel->getFiltered($filters);
        } else {
            $products = $this->productModel->getAll();
        }
        
        $categories = $this->categoryModel->getAll();
        $suppliers = $this->supplierModel->getAll();
        
        require 'views/products/index.php';
    }
    
    public function create() {
        $errors = [];
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                ':name' => trim($_POST['name'] ?? ''),
                ':category_id' => $_POST['category_id'] ?? 0,
                ':supplier_id' => $_POST['supplier_id'] ?? 0,
                ':price' => floatval($_POST['price'] ?? 0),
                ':stock_quantity' => intval($_POST['stock_quantity'] ?? 0),
                ':description' => trim($_POST['description'] ?? '')
            ];
            
            // Валидация
            if (empty($data[':name'])) {
                $errors[] = 'Название товара обязательно';
            }
            
            if (empty($data[':category_id']) || $data[':category_id'] == 0) {
                $errors[] = 'Выберите категорию';
            }
            
            if (empty($data[':supplier_id']) || $data[':supplier_id'] == 0) {
                $errors[] = 'Выберите поставщика';
            }
            
            if ($data[':price'] <= 0) {
                $errors[] = 'Цена должна быть больше 0';
            }
            
            if ($data[':stock_quantity'] < 0) {
                $errors[] = 'Количество не может быть отрицательным';
            }
            
            if (empty($errors)) {
                if ($this->productModel->create($data)) {
                    header('Location: index.php?controller=product&action=index&success=1');
                    exit();
                } else {
                    $errors[] = 'Ошибка при создании товара';
                }
            }
        }
        
        $categories = $this->categoryModel->getAll();
        $suppliers = $this->supplierModel->getAll();
        require 'views/products/create.php';
    }
    
    public function edit($id) {
        $errors = [];
        
        $product = $this->productModel->getById($id);
        
        if (!$product) {
            header('Location: index.php?controller=product&action=index&error=not_found');
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                ':name' => trim($_POST['name'] ?? ''),
                ':category_id' => $_POST['category_id'] ?? 0,
                ':supplier_id' => $_POST['supplier_id'] ?? 0,
                ':price' => floatval($_POST['price'] ?? 0),
                ':stock_quantity' => intval($_POST['stock_quantity'] ?? 0),
                ':description' => trim($_POST['description'] ?? '')
            ];
            
            // Валидация
            if (empty($data[':name'])) {
                $errors[] = 'Название товара обязательно';
            }
            
            if (empty($data[':category_id']) || $data[':category_id'] == 0) {
                $errors[] = 'Выберите категорию';
            }
            
            if (empty($data[':supplier_id']) || $data[':supplier_id'] == 0) {
                $errors[] = 'Выберите поставщика';
            }
            
            if ($data[':price'] <= 0) {
                $errors[] = 'Цена должна быть больше 0';
            }
            
            if ($data[':stock_quantity'] < 0) {
                $errors[] = 'Количество не может быть отрицательным';
            }
            
            if (empty($errors)) {
                if ($this->productModel->update($id, $data)) {
                    header('Location: index.php?controller=product&action=index&success=1');
                    exit();
                } else {
                    $errors[] = 'Ошибка при обновлении товара. Проверьте данные и попробуйте снова.';
                }
            }
        }
        
        $categories = $this->categoryModel->getAll();
        $suppliers = $this->supplierModel->getAll();
        require 'views/products/edit.php';
    }
    
    public function delete($id) {
        if ($this->productModel->delete($id)) {
            header('Location: index.php?controller=product&action=index&success=1');
        } else {
            header('Location: index.php?controller=product&action=index&error=1');
        }
        exit();
    }
    
    public function show($id) {
        $product = $this->productModel->getById($id);
        
        if (!$product) {
            header('Location: index.php?controller=product&action=index&error=not_found');
            exit();
        }
        
        require 'views/products/show.php';
    }
    
    public function export() {
        $filters = [
            'search' => $_GET['search'] ?? '',
            'category_id' => $_GET['category_id'] ?? '',
            'supplier_id' => $_GET['supplier_id'] ?? '',
            'stock' => $_GET['stock'] ?? '',
            'sort' => $_GET['sort'] ?? ''
        ];
        
        $products = $this->productModel->getFiltered($filters);
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=products_' . date('Y-m-d') . '.csv');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Название', 'Категория', 'Поставщик', 'Цена', 'Количество', 'Описание'], ';');
        
        foreach ($products as $product) {
            fputcsv($output, [
                $product['id'],
                $product['name'],
                $product['category_name'] ?? '',
                $product['supplier_name'] ?? '',
                $product['price'],
                $product['stock_quantity'],
                $product['description'] ?? ''
            ], ';');
        }
        
        fclose($output);
        exit();
    }
}
?>