<?php
// Этот файл обрабатывает логику создания товара

session_start();
require_once '../../models/Product.php';
require_once '../../models/Category.php';
require_once '../../models/Supplier.php';
require_once '../../models/Database.php';

$errors = [];

// Проверка метода запроса
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?controller=product&action=create');
    exit();
}

// Получение и валидация данных
$name = trim($_POST['name'] ?? '');
$categoryId = (int)($_POST['category_id'] ?? 0);
$supplierId = (int)($_POST['supplier_id'] ?? 0);
$price = (float)($_POST['price'] ?? 0);
$stockQuantity = (int)($_POST['stock_quantity'] ?? 0);
$description = trim($_POST['description'] ?? '');

// Валидация
if (empty($name)) {
    $errors[] = 'Название товара обязательно для заполнения';
} elseif (strlen($name) > 200) {
    $errors[] = 'Название товара не должно превышать 200 символов';
}

if ($categoryId <= 0) {
    $errors[] = 'Не выбрана категория';
}

if ($supplierId <= 0) {
    $errors[] = 'Не выбран поставщик';
}

if ($price <= 0) {
    $errors[] = 'Цена должна быть больше 0';
}

if ($stockQuantity < 0) {
    $errors[] = 'Количество не может быть отрицательным';
}

if (strlen($description) > 1000) {
    $errors[] = 'Описание не должно превышать 1000 символов';
}

// Проверка существования категории и поставщика
if ($categoryId > 0) {
    $categoryModel = new Category();
    $category = $categoryModel->getById($categoryId);
    if (!$category) {
        $errors[] = 'Выбранная категория не существует';
    }
}

if ($supplierId > 0) {
    $supplierModel = new Supplier();
    $supplier = $supplierModel->getById($supplierId);
    if (!$supplier) {
        $errors[] = 'Выбранный поставщик не существует';
    }
}

// Если есть ошибки, возвращаем к форме
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old_data'] = [
        'name' => $name,
        'category_id' => $categoryId,
        'supplier_id' => $supplierId,
        'price' => $price,
        'stock_quantity' => $stockQuantity,
        'description' => $description
    ];
    header('Location: index.php?controller=product&action=create');
    exit();
}

// Создание товара
try {
    $productModel = new Product();
    
    // Проверка существования товара с таким же названием
    $existingProducts = $productModel->getAll();
    foreach ($existingProducts as $existingProduct) {
        if (strtolower($existingProduct['name']) === strtolower($name)) {
            $errors[] = 'Товар с таким названием уже существует';
            $_SESSION['errors'] = $errors;
            header('Location: index.php?controller=product&action=create');
            exit();
        }
    }
    
    $data = [
        ':name' => $name,
        ':category_id' => $categoryId,
        ':supplier_id' => $supplierId,
        ':price' => $price,
        ':stock_quantity' => $stockQuantity
    ];
    
    if ($productModel->create($data)) {
        // Очистка временных данных сессии
        if (isset($_SESSION['errors'])) unset($_SESSION['errors']);
        if (isset($_SESSION['old_data'])) unset($_SESSION['old_data']);
        
        header('Location: index.php?controller=product&action=index&success=1');
        exit();
    } else {
        throw new Exception('Ошибка при создании товара');
    }
} catch (Exception $e) {
    $errors[] = $e->getMessage();
    $_SESSION['errors'] = $errors;
    header('Location: index.php?controller=product&action=create');
    exit();
}
?>