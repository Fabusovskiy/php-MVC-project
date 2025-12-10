<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Удалить заказ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
</head>
<body>
    <?php include 'layouts/header.php'; ?>
    
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <h4 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Удалить заказ</h4>
                    </div>
                    <div class="card-body">
                        <?php if (!$order): ?>
                            <div class="alert alert-danger">
                                Заказ не найден
                            </div>
                            <a href="index.php?controller=order&action=index" class="btn btn-primary">
                                Вернуться к списку
                            </a>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                <h5><i class="bi bi-exclamation-triangle-fill"></i> Внимание!</h5>
                                <p>Вы собираетесь удалить заказ:</p>
                                
                                <div class="alert alert-info">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <strong>Заказ #</strong> <?= $order['id'] ?><br>
                                            <strong>Дата:</strong> <?= date('d.m.Y H:i', strtotime($order['order_date'])) ?><br>
                                            <strong>Статус:</strong> 
                                            <span class="badge bg-<?= getStatusColor($order['status']) ?>">
                                                <?= getStatusText($order['status']) ?>
                                            </span>
                                        </div>
                                        <div class="col-md-6">
                                            <strong>Клиент:</strong> <?= htmlspecialchars($order['last_name']) ?> <?= htmlspecialchars($order['first_name']) ?><br>
                                            <strong>Сумма:</strong> <?= number_format($order['total_amount'], 2) ?> руб.<br>
                                            <strong>Товаров:</strong> <?= count($order['items']) ?> шт.
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="alert alert-danger">
                                    <i class="bi bi-exclamation-octagon"></i>
                                    <strong>Это действие невозможно отменить!</strong><br>
                                    Все товары из заказа будут возвращены на склад.<br>
                                    Информация о заказе будет полностью удалена из системы.
                                </div>
                                
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0">Товары в заказе</h6>
                                    </div>
                                    <div class="card-body">
                                        <?php if (empty($order['items'])): ?>
                                            <p class="text-muted mb-0">Нет товаров в заказе</p>
                                        <?php else: ?>
                                            <div class="table-responsive">
                                                <table class="table table-sm">
                                                    <thead>
                                                        <tr>
                                                            <th>Товар</th>
                                                            <th class="text-center">Кол-во</th>
                                                            <th class="text-end">Цена</th>
                                                            <th class="text-end">Сумма</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($order['items'] as $item): ?>
                                                        <tr>
                                                            <td>
                                                                <?= htmlspecialchars($item['product_name']) ?><br>
                                                                <small class="text-muted">ID: <?= $item['product_id'] ?></small>
                                                            </td>
                                                            <td class="text-center"><?= $item['quantity'] ?></td>
                                                            <td class="text-end"><?= number_format($item['price_at_time'], 2) ?> руб.</td>
                                                            <td class="text-end">
                                                                <?= number_format($item['price_at_time'] * $item['quantity'], 2) ?> руб.
                                                            </td>
                                                        </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                    <tfoot>
                                                        <tr class="table-success">
                                                            <th colspan="3" class="text-end">Итого:</th>
                                                            <th class="text-end">
                                                                <?= number_format($order['total_amount'], 2) ?> руб.
                                                            </th>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <form action="index.php?controller=order&action=delete&id=<?= $order['id'] ?>" method="POST" id="deleteForm">
                                <div class="mb-3">
                                    <label for="confirmation" class="form-label">
                                        Для подтверждения удаления введите номер заказа:
                                    </label>
                                    <input type="text" class="form-control" id="confirmation" 
                                           name="confirmation" placeholder="Введите номер заказа" required>
                                    <div class="form-text">
                                        Введите: <strong>УДАЛИТЬ <?= $order['id'] ?></strong>
                                    </div>
                                </div>

                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="return_stock" name="return_stock" checked required>
                                    <label class="form-check-label" for="return_stock">
                                        <i class="bi bi-arrow-counterclockwise"></i>
                                        Вернуть товары на склад
                                    </label>
                                </div>

                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="confirm_delete" name="confirm_delete" required>
                                    <label class="form-check-label text-danger" for="confirm_delete">
                                        <i class="bi bi-exclamation-triangle"></i>
                                        Я понимаю, что это действие невозможно отменить
                                    </label>
                                </div>

                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <button type="submit" class="btn btn-danger">
                                        <i class="bi bi-trash"></i> Удалить заказ
                                    </button>
                                    <a href="index.php?controller=order&action=show&id=<?= $order['id'] ?>" 
                                       class="btn btn-secondary">
                                        <i class="bi bi-x-circle"></i> Отмена
                                    </a>
                                </div>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('deleteForm').addEventListener('submit', function(e) {
            const confirmation = document.getElementById('confirmation').value.trim().toUpperCase();
            const requiredText = "УДАЛИТЬ <?= $order['id'] ?>";
            
            if (confirmation !== requiredText) {
                e.preventDefault();
                alert('Текст подтверждения введен неверно! Введите: ' + requiredText);
                return false;
            }
            
            const confirmDelete = document.getElementById('confirm_delete');
            if (!confirmDelete.checked) {
                e.preventDefault();
                alert('Необходимо подтвердить, что вы понимаете последствия удаления');
                return false;
            }
            
            return confirm('ВЫ УВЕРЕНЫ? Заказ будет полностью удален. Это действие НЕЛЬЗЯ отменить!');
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