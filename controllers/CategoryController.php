<?php
require_once 'models/Category.php';
require_once 'models/Product.php';

class CategoryController {
    private $categoryModel;
    private $productModel;
    
    public function __construct() {
        $this->categoryModel = new Category();
        $this->productModel = new Product();
    }
    
    public function index() {
        $categories = $this->categoryModel->getAll();
        require 'views/categories/index.php';
    }
    
    public function create() {
        $errors = [];
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                ':name' => trim($_POST['name'] ?? ''),
                ':description' => trim($_POST['description'] ?? '')
            ];
            
            // Валидация
            if (empty($data[':name'])) {
                $errors[] = 'Название категории обязательно';
            }
            
            if (empty($errors)) {
                if ($this->categoryModel->create($data)) {
                    header('Location: index.php?controller=category&action=index&success=1');
                    exit();
                } else {
                    $errors[] = 'Ошибка при создании категории';
                }
            }
        }
        
        require 'views/categories/create.php';
    }
    
    public function edit($id) {
        $errors = [];
        
        // Всегда получаем категорию для отображения формы
        $category = $this->categoryModel->getById($id);
        
        if (!$category) {
            header('Location: index.php?controller=category&action=index&error=not_found');
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                ':name' => trim($_POST['name'] ?? ''),
                ':description' => trim($_POST['description'] ?? '')
            ];
            
            // Валидация
            if (empty($data[':name'])) {
                $errors[] = 'Название категории обязательно';
            }
            
            if (empty($errors)) {
                if ($this->categoryModel->update($id, $data)) {
                    header('Location: index.php?controller=category&action=index&success=1');
                    exit();
                } else {
                    $errors[] = 'Ошибка при обновлении категории. Проверьте данные и попробуйте снова.';
                }
            }
        }
        
        require 'views/categories/edit.php';
    }
    
    public function delete($id) {
        if ($this->categoryModel->delete($id)) {
            header('Location: index.php?controller=category&action=index&success=1');
        } else {
            header('Location: index.php?controller=category&action=index&error=1');
        }
        exit();
    }
    
    public function show($id) {
        $category = $this->categoryModel->getById($id);
        if (!$category) {
            header('Location: index.php?controller=category&action=index&error=1');
            exit();
        }
        $products = $this->productModel->getByCategory($id);
        require 'views/categories/show.php';
    }
}
?>