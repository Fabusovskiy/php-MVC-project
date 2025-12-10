<?php
// Этот файл обрабатывает логику создания поставщика

session_start();
require_once '../../models/Supplier.php';
require_once '../../models/Database.php';

$errors = [];

// Проверка метода запроса
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?controller=supplier&action=create');
    exit();
}

// Получение и валидация данных
$name = trim($_POST['name'] ?? '');
$contactPerson = trim($_POST['contact_person'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$address = trim($_POST['address'] ?? '');

// Валидация
if (empty($name)) {
    $errors[] = 'Название компании обязательно для заполнения';
} elseif (strlen($name) > 200) {
    $errors[] = 'Название компании не должно превышать 200 символов';
}

if (strlen($contactPerson) > 100) {
    $errors[] = 'Имя контактного лица не должно превышать 100 символов';
}

if (!empty($email)) {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Некорректный email адрес';
    } elseif (strlen($email) > 100) {
        $errors[] = 'Email не должен превышать 100 символов';
    }
}

if (strlen($phone) > 20) {
    $errors[] = 'Телефон не должен превышать 20 символов';
}

if (strlen($address) > 500) {
    $errors[] = 'Адрес не должен превышать 500 символов';
}

// Если есть ошибки, возвращаем к форме
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old_data'] = [
        'name' => $name,
        'contact_person' => $contactPerson,
        'phone' => $phone,
        'email' => $email,
        'address' => $address
    ];
    header('Location: index.php?controller=supplier&action=create');
    exit();
}

// Создание поставщика
try {
    $supplierModel = new Supplier();
    
    // Проверка уникальности email
    if (!empty($email)) {
        $existingSupplier = $supplierModel->getByEmail($email);
        if ($existingSupplier) {
            $errors[] = 'Поставщик с таким email уже существует';
            $_SESSION['errors'] = $errors;
            header('Location: index.php?controller=supplier&action=create');
            exit();
        }
    }
    
    $data = [
        ':name' => $name,
        ':contact_person' => $contactPerson ?: null,
        ':phone' => $phone ?: null,
        ':email' => $email ?: null,
        ':address' => $address ?: null
    ];
    
    if ($supplierModel->create($data)) {
        // Очистка временных данных сессии
        if (isset($_SESSION['errors'])) unset($_SESSION['errors']);
        if (isset($_SESSION['old_data'])) unset($_SESSION['old_data']);
        
        header('Location: index.php?controller=supplier&action=index&success=1');
        exit();
    } else {
        throw new Exception('Ошибка при создании поставщика');
    }
} catch (Exception $e) {
    $errors[] = $e->getMessage();
    $_SESSION['errors'] = $errors;
    header('Location: index.php?controller=supplier&action=create');
    exit();
}
?>