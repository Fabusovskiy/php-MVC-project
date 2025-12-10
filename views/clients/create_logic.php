<?php
// Этот файл обрабатывает логику создания клиента

session_start();
require_once '../../models/Client.php';
require_once '../../models/Database.php';

$errors = [];

// Проверка метода запроса
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?controller=client&action=create');
    exit();
}

// Получение и валидация данных
$firstName = trim($_POST['first_name'] ?? '');
$lastName = trim($_POST['last_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$registrationDate = trim($_POST['registration_date'] ?? date('Y-m-d'));

// Валидация
if (empty($firstName)) {
    $errors[] = 'Имя обязательно для заполнения';
} elseif (strlen($firstName) > 100) {
    $errors[] = 'Имя не должно превышать 100 символов';
}

if (empty($lastName)) {
    $errors[] = 'Фамилия обязательна для заполнения';
} elseif (strlen($lastName) > 100) {
    $errors[] = 'Фамилия не должна превышать 100 символов';
}

if (!empty($email)) {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Некорректный email адрес';
    } elseif (strlen($email) > 150) {
        $errors[] = 'Email не должен превышать 150 символов';
    }
}

if (strlen($phone) > 20) {
    $errors[] = 'Телефон не должен превышать 20 символов';
}

if (strlen($address) > 500) {
    $errors[] = 'Адрес не должен превышать 500 символов';
}

// Проверка даты
if (!empty($registrationDate)) {
    $date = DateTime::createFromFormat('Y-m-d', $registrationDate);
    if (!$date || $date->format('Y-m-d') !== $registrationDate) {
        $errors[] = 'Некорректная дата регистрации';
    }
}

// Если есть ошибки, возвращаем к форме
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old_data'] = [
        'first_name' => $firstName,
        'last_name' => $lastName,
        'email' => $email,
        'phone' => $phone,
        'address' => $address,
        'registration_date' => $registrationDate
    ];
    header('Location: index.php?controller=client&action=create');
    exit();
}

// Создание клиента
try {
    $clientModel = new Client();
    
    // Проверка уникальности email
    if (!empty($email)) {
        $existingClient = $clientModel->getByEmail($email);
        if ($existingClient) {
            $errors[] = 'Клиент с таким email уже существует';
            $_SESSION['errors'] = $errors;
            header('Location: index.php?controller=client&action=create');
            exit();
        }
    }
    
    $data = [
        ':first_name' => $firstName,
        ':last_name' => $lastName,
        ':email' => $email ?: null,
        ':phone' => $phone ?: null,
        ':address' => $address ?: null,
        ':registration_date' => $registrationDate
    ];
    
    if ($clientModel->create($data)) {
        // Очистка временных данных сессии
        if (isset($_SESSION['errors'])) unset($_SESSION['errors']);
        if (isset($_SESSION['old_data'])) unset($_SESSION['old_data']);
        
        header('Location: index.php?controller=client&action=index&success=1');
        exit();
    } else {
        throw new Exception('Ошибка при создании клиента');
    }
} catch (Exception $e) {
    $errors[] = $e->getMessage();
    $_SESSION['errors'] = $errors;
    header('Location: index.php?controller=client&action=create');
    exit();
}
?>