<?php
// Этот файл обрабатывает логику создания заказа

session_start();
require_once '../../models/Order.php';
require_once '../../models/Product.php';
require_once '../../models/Client.php';
require_once '../../models/Database.php';

$errors = [];

// Проверка метода запроса
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?controller=order&action=create');
    exit();
}

// Получение данных
$clientId = (int)($_POST['client_id'] ?? 0);
$status = trim($_POST['status'] ?? 'pending');
$items = $_POST['items'] ?? [];
$totalAmount = (float)($_POST['total_amount'] ?? 0);

// Валидация
if ($clientId <= 0) {
    $errors[] = 'Не выбран клиент';
}

if (!in_array($status, ['pending', 'processing', 'completed', 'cancelled'])) {
    $errors[] = 'Некорректный статус заказа';
}

if (empty($items) || !is_array($items)) {
    $errors[] = 'Нет товаров в заказе';
} else {
    foreach ($items as $index => $item) {
        if (empty($item['product_id']) || $item['product_id'] <= 0) {
            continue; // Пропускаем пустые товары
        }
        
        $productId = (int)$item['product_id'];
        $quantity = (int)($item['quantity'] ?? 0);
        $price = (float)($item['price'] ?? 0);
        
        if ($quantity <= 0) {
            $errors[] = "Товар #{$productId}: некорректное количество";
        }
        
        if ($price < 0) {
            $errors[] = "Товар #{$productId}: некорректная цена";
        }
    }
}

if ($totalAmount < 0) {
    $errors[] = 'Некорректная сумма заказа';
}

// Если есть ошибки, возвращаем к форме
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old_data'] = $_POST;
    header('Location: index.php?controller=order&action=create');
    exit();
}

try {
    // Проверка клиента
    $clientModel = new Client();
    $client = $clientModel->getById($clientId);
    if (!$client) {
        $errors[] = 'Клиент не найден';
        $_SESSION['errors'] = $errors;
        header('Location: index.php?controller=order&action=create');
        exit();
    }
    
    // Проверка наличия товаров
    $productModel = new Product();
    $orderItems = [];
    
    foreach ($items as $item) {
        if (empty($item['product_id']) || $item['product_id'] <= 0) {
            continue;
        }
        
        $productId = (int)$item['product_id'];
        $quantity = (int)$item['quantity'];
        
        $product = $productModel->getById($productId);
        if (!$product) {
            $errors[] = "Товар #{$productId} не найден";
            continue;
        }
        
        if ($product['stock_quantity'] < $quantity) {
            $errors[] = "Товар '{$product['name']}' (ID: {$productId}): недостаточно на складе. Остаток: {$product['stock_quantity']}, запрошено: {$quantity}";
            continue;
        }
        
        $price = (float)$item['price'];
        if ($price <= 0) {
            $price = $product['price'];
        }
        
        $orderItems[] = [
            'product_id' => $productId,
            'quantity' => $quantity,
            'price' => $price,
            'product_name' => $product['name']
        ];
    }
    
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header('Location: index.php?controller=order&action=create');
        exit();
    }
    
    if (empty($orderItems)) {
        $errors[] = 'Нет товаров для добавления в заказ';
        $_SESSION['errors'] = $errors;
        header('Location: index.php?controller=order&action=create');
        exit();
    }
    
    // Пересчет суммы
    $recalculatedTotal = 0;
    foreach ($orderItems as $item) {
        $recalculatedTotal += $item['price'] * $item['quantity'];
    }
    
    // Создание заказа
    $orderModel = new Order();
    $orderData = [
        'client_id' => $clientId,
        'status' => $status,
        'total_amount' => $recalculatedTotal,
        'items' => $orderItems
    ];
    
    $orderId = $orderModel->create($orderData);
    
    if ($orderId) {
        // Очистка временных данных
        if (isset($_SESSION['errors'])) unset($_SESSION['errors']);
        if (isset($_SESSION['old_data'])) unset($_SESSION['old_data']);
        
        header("Location: index.php?controller=order&action=show&id={$orderId}&success=1");
        exit();
    } else {
        throw new Exception('Ошибка при создании заказа');
    }
    
} catch (Exception $e) {
    $errors[] = $e->getMessage();
    $_SESSION['errors'] = $errors;
    header('Location: index.php?controller=order&action=create');
    exit();
}
?>