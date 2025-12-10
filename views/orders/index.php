<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Заказы</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <style>
        .order-card {
            transition: all 0.3s;
            border-left: 4px solid;
        }
        .order-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .status-pending { border-left-color: #ffc107; }
        .status-processing { border-left-color: #0dcaf0; }
        .status-completed { border-left-color: #198754; }
        .status-cancelled { border-left-color: #dc3545; }
        .badge-status {
            font-size: 0.75em;
            padding: 0.25em 0.75em;
        }
        .modal-order-img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
            background: linear-gradient(45deg, #0d6efd, #0dcaf0);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }
        .timeline {
            position: relative;
            padding-left: 20px;
        }
        .timeline::before {
            content: '';
            position: absolute;
            left: 6px;
            top: 0;
            bottom: 0;
            width: 2px;
            background-color: #dee2e6;
        }
        .timeline-item {
            position: relative;
            margin-bottom: 15px;
        }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -20px;
            top: 5px;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background-color: #0d6efd;
            border: 2px solid white;
        }
    </style>
</head>
<body>
    
    <div class="container-fluid mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1><i class="bi bi-cart"></i> Заказы</h1>
                <p class="text-muted">Управление заказами клиентов</p>
            </div>
            <div>
                <a href="index.php?controller=order&action=create" class="btn btn-primary">
                    <i class="bi bi-cart-plus"></i> Новый заказ
                </a>
            </div>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Операция выполнена успешно!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Фильтры -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <input type="hidden" name="controller" value="order">
                    <input type="hidden" name="action" value="index">
                    
                    <div class="col-md-2">
                        <label class="form-label">Статус</label>
                        <select class="form-select" name="status">
                            <option value="">Все статусы</option>
                            <option value="pending" <?= ($_GET['status'] ?? '') == 'pending' ? 'selected' : '' ?>>Ожидание</option>
                            <option value="processing" <?= ($_GET['status'] ?? '') == 'processing' ? 'selected' : '' ?>>В обработке</option>
                            <option value="completed" <?= ($_GET['status'] ?? '') == 'completed' ? 'selected' : '' ?>>Завершен</option>
                            <option value="cancelled" <?= ($_GET['status'] ?? '') == 'cancelled' ? 'selected' : '' ?>>Отменен</option>
                        </select>
                    </div>
                    
                    <div class="col-md-2">
                        <label class="form-label">Дата от</label>
                        <input type="date" class="form-control" name="date_from" 
                               value="<?= htmlspecialchars($_GET['date_from'] ?? '') ?>">
                    </div>
                    
                    <div class="col-md-2">
                        <label class="form-label">Дата до</label>
                        <input type="date" class="form-control" name="date_to" 
                               value="<?= htmlspecialchars($_GET['date_to'] ?? '') ?>">
                    </div>
                    
                    <div class="col-md-3">
                        <label class="form-label">Клиент</label>
                        <select class="form-select" name="client_id">
                            <option value="">Все клиенты</option>
                            <?php foreach ($clients as $client): ?>
                                <option value="<?= $client['id'] ?? 0 ?>" 
                                        <?= ($_GET['client_id'] ?? '') == $client['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($client['last_name'] ?? '') ?> <?= htmlspecialchars($client['first_name'] ?? '') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-3">
                        <label class="form-label">Сортировка</label>
                        <select class="form-select" name="sort">
                            <option value="">По умолчанию</option>
                            <option value="date_desc" <?= ($_GET['sort'] ?? '') == 'date_desc' ? 'selected' : '' ?>>По дате (новые)</option>
                            <option value="date_asc" <?= ($_GET['sort'] ?? '') == 'date_asc' ? 'selected' : '' ?>>По дате (старые)</option>
                            <option value="amount_desc" <?= ($_GET['sort'] ?? '') == 'amount_desc' ? 'selected' : '' ?>>По сумме (убыв.)</option>
                            <option value="amount_asc" <?= ($_GET['sort'] ?? '') == 'amount_asc' ? 'selected' : '' ?>>По сумме (возр.)</option>
                        </select>
                    </div>
                    
                    <div class="col-md-12 d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-funnel"></i> Применить фильтры
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Список заказов -->
        <div class="row">
            <?php if (empty($orders)): ?>
                <div class="col-12">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> Заказы не найдены
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($orders as $order): 
                    $orderStatus = $order['status'] ?? 'pending';
                    $clientFirstName = $order['first_name'] ?? '';
                    $clientLastName = $order['last_name'] ?? '';
                    $clientEmail = $order['email'] ?? '';
                    $clientPhone = $order['phone'] ?? '';
                    $itemsCount = $order['items_count'] ?? 0;
                    $totalAmount = $order['total_amount'] ?? 0;
                    $orderId = $order['id'] ?? 0;
                    $orderDate = $order['order_date'] ?? date('Y-m-d H:i:s');
                ?>
                <div class="col-md-6 mb-4">
                    <div class="card order-card status-<?= $orderStatus ?>">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-0">
                                    Заказ #<?= $orderId ?>
                                    <span class="badge bg-<?= getStatusColor($orderStatus) ?> badge-status">
                                        <?= getStatusText($orderStatus) ?>
                                    </span>
                                </h5>
                            </div>
                            <div class="text-end">
                                <strong class="text-success"><?= number_format($totalAmount, 2) ?> руб.</strong>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6><i class="bi bi-person"></i> Клиент</h6>
                                    <p class="mb-1">
                                        <strong><?= htmlspecialchars($clientLastName) ?> <?= htmlspecialchars($clientFirstName) ?></strong>
                                    </p>
                                    <?php if (!empty($clientEmail)): ?>
                                        <p class="mb-1">
                                            <i class="bi bi-envelope"></i> <?= htmlspecialchars($clientEmail) ?>
                                        </p>
                                    <?php endif; ?>
                                    <?php if (!empty($clientPhone)): ?>
                                        <p class="mb-0">
                                            <i class="bi bi-telephone"></i> <?= htmlspecialchars($clientPhone) ?>
                                        </p>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <h6><i class="bi bi-clock"></i> Информация</h6>
                                    <p class="mb-1">
                                        <strong>Дата:</strong> 
                                        <?php 
                                        echo date('d.m.Y H:i', strtotime($orderDate));
                                        ?>
                                    </p>
                                    <p class="mb-1">
                                        <strong>Товаров:</strong> <?= $itemsCount ?> шт.
                                    </p>
                                    <p class="mb-0">
                                        <strong>Сумма:</strong> <?= number_format($totalAmount, 2) ?> руб.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <button type="button" class="btn btn-sm btn-outline-primary btn-view-order"
                                            data-id="<?= $orderId ?>"
                                            data-client="<?= htmlspecialchars($clientLastName) ?> <?= htmlspecialchars($clientFirstName) ?>"
                                            data-email="<?= htmlspecialchars($clientEmail) ?>"
                                            data-phone="<?= htmlspecialchars($clientPhone) ?>"
                                            data-date="<?= date('d.m.Y H:i', strtotime($orderDate)) ?>"
                                            data-items="<?= $itemsCount ?>"
                                            data-amount="<?= number_format($totalAmount, 2) ?>"
                                            data-status="<?= $orderStatus ?>"
                                            data-status-text="<?= getStatusText($orderStatus) ?>">
                                        <i class="bi bi-eye"></i> Подробнее
                                    </button>
                                    <a href="index.php?controller=order&action=edit&id=<?= $orderId ?>" 
                                       class="btn btn-sm btn-outline-warning">
                                        <i class="bi bi-pencil"></i> Редактировать
                                    </a>
                                </div>
                                <div>
                                    <?php if ($orderStatus == 'pending'): ?>
                                        <a href="index.php?controller=order&action=updateStatus&id=<?= $orderId ?>&status=processing" 
                                           class="btn btn-sm btn-success"
                                           onclick="return confirm('Начать обработку заказа?')">
                                            <i class="bi bi-play-circle"></i> Начать обработку
                                        </a>
                                    <?php elseif ($orderStatus == 'processing'): ?>
                                        <a href="index.php?controller=order&action=updateStatus&id=<?= $orderId ?>&status=completed" 
                                           class="btn btn-sm btn-success"
                                           onclick="return confirm('Завершить заказ?')">
                                            <i class="bi bi-check-circle"></i> Завершить
                                        </a>
                                    <?php endif; ?>
                                    <a href="index.php?controller=order&action=delete&id=<?= $orderId ?>" 
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Удалить заказ?')">
                                        <i class="bi bi-trash"></i> Удалить
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Статистика -->
        <div class="row mt-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Всего заказов</h6>
                                <h2><?= $statistics['total_orders'] ?? 0 ?></h2>
                            </div>
                            <div class="display-4">
                                <i class="bi bi-cart"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Общий доход</h6>
                                <h2><?= number_format($statistics['total_revenue'] ?? 0, 2) ?> руб.</h2>
                            </div>
                            <div class="display-4">
                                <i class="bi bi-cash-stack"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Средний заказ</h6>
                                <h2><?= number_format($statistics['avg_order_value'] ?? 0, 2) ?> руб.</h2>
                            </div>
                            <div class="display-4">
                                <i class="bi bi-graph-up"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Первый заказ</h6>
                                <h6><?= !empty($statistics['first_order_date']) ? date('d.m.Y', strtotime($statistics['first_order_date'])) : 'Нет' ?></h6>
                            </div>
                            <div class="display-4">
                                <i class="bi bi-calendar"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Модальное окно для просмотра заказа -->
    <div class="modal fade" id="orderModal" tabindex="-1" aria-labelledby="orderModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="orderModalLabel">
                        <i class="bi bi-cart"></i> Заказ #<span id="modalOrderId"></span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-4">
                        <div class="col-md-8">
                            <div class="modal-order-img mb-3">
                                <i class="bi bi-cart display-4"></i>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-end">
                                <h3 class="text-success" id="modalOrderAmount">0 руб.</h3>
                                <span class="badge" id="modalOrderStatus">Статус</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6><i class="bi bi-person"></i> Информация о клиенте</h6>
                            <div class="card">
                                <div class="card-body">
                                    <p><strong>Клиент:</strong> <span id="modalOrderClient"></span></p>
                                    <p><strong>Email:</strong> <span id="modalOrderEmail"></span></p>
                                    <p><strong>Телефон:</strong> <span id="modalOrderPhone"></span></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="bi bi-clock"></i> Информация о заказе</h6>
                            <div class="card">
                                <div class="card-body">
                                    <p><strong>Дата заказа:</strong> <span id="modalOrderDate"></span></p>
                                    <p><strong>Количество товаров:</strong> <span id="modalOrderItems"></span> шт.</p>
                                    <p><strong>Общая сумма:</strong> <span id="modalOrderTotal"></span> руб.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <h6><i class="bi bi-list-check"></i> История статусов</h6>
                        <div class="timeline">
                            <div class="timeline-item">
                                <strong>Создан</strong>
                                <div class="text-muted small">Заказ создан и ожидает обработки</div>
                            </div>
                            <div class="timeline-item">
                                <strong id="modalOrderStatusText">В обработке</strong>
                                <div class="text-muted small" id="modalOrderStatusDesc">Заказ обрабатывается</div>
                            </div>
                            <div class="timeline-item">
                                <strong>Завершен</strong>
                                <div class="text-muted small">Заказ успешно выполнен</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert" id="modalOrderAlert">
                        <i class="bi bi-info-circle"></i> <span id="modalOrderMessage"></span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                    <a href="#" id="modalOrderEditBtn" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Редактировать
                    </a>
                    <div id="modalOrderActions"></div>
                    <a href="#" id="modalOrderDeleteBtn" class="btn btn-danger" onclick="return confirm('Удалить заказ?')">
                        <i class="bi bi-trash"></i> Удалить
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);

        // Обработка кнопки "Подробнее" для заказов
        document.querySelectorAll('.btn-view-order').forEach(button => {
            button.addEventListener('click', function() {
                const orderId = this.getAttribute('data-id');
                const client = this.getAttribute('data-client');
                const email = this.getAttribute('data-email');
                const phone = this.getAttribute('data-phone');
                const date = this.getAttribute('data-date');
                const items = this.getAttribute('data-items');
                const amount = this.getAttribute('data-amount');
                const status = this.getAttribute('data-status');
                const statusText = this.getAttribute('data-status-text');
                
                // Заполняем модальное окно данными
                document.getElementById('modalOrderId').textContent = orderId;
                document.getElementById('modalOrderClient').textContent = client;
                document.getElementById('modalOrderEmail').textContent = email || 'Не указан';
                document.getElementById('modalOrderPhone').textContent = phone || 'Не указан';
                document.getElementById('modalOrderDate').textContent = date;
                document.getElementById('modalOrderItems').textContent = items;
                document.getElementById('modalOrderTotal').textContent = amount;
                document.getElementById('modalOrderAmount').textContent = amount + ' руб.';
                document.getElementById('modalOrderStatus').textContent = statusText;
                
                // Устанавливаем цвет статуса
                const statusElement = document.getElementById('modalOrderStatus');
                switch(status) {
                    case 'pending':
                        statusElement.className = 'badge bg-warning';
                        break;
                    case 'processing':
                        statusElement.className = 'badge bg-info';
                        break;
                    case 'completed':
                        statusElement.className = 'badge bg-success';
                        break;
                    case 'cancelled':
                        statusElement.className = 'badge bg-danger';
                        break;
                    default:
                        statusElement.className = 'badge bg-secondary';
                }
                
                // Сообщение о статусе
                const orderAlert = document.getElementById('modalOrderAlert');
                const orderMessage = document.getElementById('modalOrderMessage');
                
                switch(status) {
                    case 'pending':
                        orderAlert.className = 'alert alert-warning';
                        orderMessage.textContent = 'Заказ ожидает обработки. Можно начать обработку.';
                        break;
                    case 'processing':
                        orderAlert.className = 'alert alert-info';
                        orderMessage.textContent = 'Заказ находится в обработке. Можно завершить заказ.';
                        break;
                    case 'completed':
                        orderAlert.className = 'alert alert-success';
                        orderMessage.textContent = 'Заказ успешно завершен.';
                        break;
                    case 'cancelled':
                        orderAlert.className = 'alert alert-danger';
                        orderMessage.textContent = 'Заказ отменен.';
                        break;
                }
                
                // Ссылки на действия
                document.getElementById('modalOrderEditBtn').href = `index.php?controller=order&action=edit&id=${orderId}`;
                document.getElementById('modalOrderDeleteBtn').href = `index.php?controller=order&action=delete&id=${orderId}`;
                
                // Динамические кнопки действий
                const actionsContainer = document.getElementById('modalOrderActions');
                actionsContainer.innerHTML = '';
                
                if (status === 'pending') {
                    actionsContainer.innerHTML = `
                        <a href="index.php?controller=order&action=updateStatus&id=${orderId}&status=processing" 
                           class="btn btn-success"
                           onclick="return confirm('Начать обработку заказа?')">
                            <i class="bi bi-play-circle"></i> Начать обработку
                        </a>
                    `;
                } else if (status === 'processing') {
                    actionsContainer.innerHTML = `
                        <a href="index.php?controller=order&action=updateStatus&id=${orderId}&status=completed" 
                           class="btn btn-success"
                           onclick="return confirm('Завершить заказ?')">
                            <i class="bi bi-check-circle"></i> Завершить
                        </a>
                    `;
                }
                
                // Обновляем текст статуса в таймлайне
                document.getElementById('modalOrderStatusText').textContent = statusText;
                document.getElementById('modalOrderStatusDesc').textContent = 
                    status === 'pending' ? 'Ожидает обработки' :
                    status === 'processing' ? 'В процессе обработки' :
                    status === 'completed' ? 'Успешно завершен' :
                    'Отменен';
                
                // Показываем модальное окно
                const modal = new bootstrap.Modal(document.getElementById('orderModal'));
                modal.show();
            });
        });
    </script>
</body>
</html>

<?php
function getStatusColor($status) {
    switch ($status) {
        case 'pending': return 'warning';
        case 'processing': return 'info';
        case 'completed': return 'success';
        case 'cancelled': return 'danger';
        default: return 'secondary';
    }
}

function getStatusText($status) {
    switch ($status) {
        case 'pending': return 'Ожидание';
        case 'processing': return 'В обработке';
        case 'completed': return 'Завершен';
        case 'cancelled': return 'Отменен';
        default: return $status;
    }
}
?>