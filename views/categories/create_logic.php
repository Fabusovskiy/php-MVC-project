<?php
// Этот файл обрабатывает логику создания категории
// Он вызывается из формы create.php

session_start();
require_once '../../models/Category.php';
require_once '../../models/Database.php';

$errors = [];

// Проверка метода запроса
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?controller=category&action=create');
    exit();
}

// Получение и валидация данных
$name = trim($_POST['name'] ?? '');
$description = trim($_POST['description'] ?? '');

// Валидация
if (empty($name)) {
    $errors[] = 'Название категории обязательно для заполнения';
} elseif (strlen($name) > 100) {
    $errors[] = 'Название категории не должно превышать 100 символов';
}

if (strlen($description) > 500) {
    $errors[] = 'Описание не должно превышать 500 символов';
}

// Если есть ошибки, возвращаем к форме
if (!empty($errors)) {
    session_start();
    $_SESSION['errors'] = $errors;
    $_SESSION['old_data'] = [
        'name' => $name,
        'description' => $description
    ];
    header('Location: index.php?controller=category&action=create');
    exit();
}

// Создание категории
try {
    $categoryModel = new Category();
    $data = [
        ':name' => $name,
        ':description' => $description
    ];
    
    if ($categoryModel->create($data)) {
        // Очистка временных данных сессии
        if (isset($_SESSION['errors'])) unset($_SESSION['errors']);
        if (isset($_SESSION['old_data'])) unset($_SESSION['old_data']);
        
        header('Location: index.php?controller=category&action=index&success=1');
        exit();
    } else {
        throw new Exception('Ошибка при создании категории');
    }
} catch (Exception $e) {
    $errors[] = $e->getMessage();
    $_SESSION['errors'] = $errors;
    header('Location: index.php?controller=category&action=create');
    exit();
}
?>