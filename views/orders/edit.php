<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактировать заказ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
</head>
<body>
    
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1><i class="bi bi-cart-check"></i> Редактировать заказ #<?= htmlspecialchars($order['id'] ?? 'N/A') ?></h1>
                <p class="text-muted">Редактирование информации о заказе</p>
            </div>
            <a href="index.php?controller=order&action=index" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Назад
            </a>
        </div>

        <?php if (!$order): ?>
            <div class="alert alert-danger">
                Заказ не найден
            </div>
            <a href="index.php?controller=order&action=index" class="btn btn-primary">
                Вернуться к списку
            </a>
        <?php else: ?>
            <form method="POST" action="index.php?controller=order&action=edit&id=<?= $order['id'] ?>">
                <div class="row">
                    <!-- Основная информация -->
                    <div class="col-md-4">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Основная информация</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Номер заказа</label>
                                    <input type="text" class="form-control" value="#<?= $order['id'] ?>" readonly>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Дата создания</label>
                                    <input type="text" class="form-control" 
                                           value="<?= date('d.m.Y H:i:s', strtotime($order['order_date'])) ?>" readonly>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="status" class="form-label">Статус заказа *</label>
                                    <select class="form-control" id="status" name="status" required>
                                        <option value="pending" <?php echo (isset($order['status']) && $order['status'] == 'pending') ? 'selected' : ''; ?>>Ожидание</option>
                                        <option value="processing" <?php echo (isset($order['status']) && $order['status'] == 'processing') ? 'selected' : ''; ?>>В обработке</option>
                                        <option value="completed" <?php echo (isset($order['status']) && $order['status'] == 'completed') ? 'selected' : ''; ?>>Завершен</option>
                                        <option value="cancelled" <?php echo (isset($order['status']) && $order['status'] == 'cancelled') ? 'selected' : ''; ?>>Отменен</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="bi bi-person"></i> Информация о клиенте</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Клиент</label>
                                    <input type="text" class="form-control" 
                                           value="<?= htmlspecialchars($order['last_name']) ?> <?= htmlspecialchars($order['first_name']) ?>" readonly>
                                </div>
                                
                                <?php if ($order['email']): ?>
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="text" class="form-control" 
                                           value="<?= htmlspecialchars($order['email']) ?>" readonly>
                                </div>
                                <?php endif; ?>
                                
                                <?php if ($order['phone']): ?>
                                <div class="mb-3">
                                    <label class="form-label">Телефон</label>
                                    <input type="text" class="form-control" 
                                           value="<?= htmlspecialchars($order['phone']) ?>" readonly>
                                </div>
                                <?php endif; ?>
                                
                                <?php if ($order['address']): ?>
                                <div class="mb-3">
                                    <label class="form-label">Адрес</label>
                                    <textarea class="form-control" rows="2" readonly><?= htmlspecialchars($order['address']) ?></textarea>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Товары в заказе -->
                    <div class="col-md-8">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="bi bi-box"></i> Товары в заказе</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Товар</th>
                                                <th class="text-center">Количество</th>
                                                <th class="text-end">Цена за шт.</th>
                                                <th class="text-end">Сумма</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (empty($order['items'])): ?>
                                                <tr>
                                                    <td colspan="4" class="text-center">Нет товаров в заказе</td>
                                                </tr>
                                            <?php else: ?>
                                                <?php foreach ($order['items'] as $item): ?>
                                                <tr>
                                                    <td>
                                                        <strong><?= htmlspecialchars($item['product_name']) ?></strong><br>
                                                        <small class="text-muted">ID: <?= $item['product_id'] ?></small>
                                                    </td>
                                                    <td class="text-center"><?= $item['quantity'] ?></td>
                                                    <td class="text-end"><?= number_format($item['price_at_time'], 2) ?> руб.</td>
                                                    <td class="text-end">
                                                        <?= number_format($item['price_at_time'] * $item['quantity'], 2) ?> руб.
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Сумма заказа -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="bi bi-calculator"></i> Сумма заказа</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="total_amount" class="form-label">Общая сумма заказа *</label>
                                            <div class="input-group">
                                                <input type="number" class="form-control" id="total_amount" 
                                                       name="total_amount" step="0.01" min="0"
                                                       value="<?= number_format($order['total_amount'], 2, '.', '') ?>" required>
                                                <span class="input-group-text">руб.</span>
                                            </div>
                                            <div class="form-text">Итоговая сумма с учетом всех товаров</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="alert alert-info">
                                            <h5>Итоговая информация</h5>
                                            <p class="mb-1">
                                                <strong>Товаров:</strong> 
                                                <?= array_sum(array_column($order['items'], 'quantity')) ?> шт.
                                            </p>
                                            <p class="mb-1">
                                                <strong>Позиций:</strong> 
                                                <?= count($order['items']) ?>
                                            </p>
                                            <hr>
                                            <h4 class="mb-0 text-success">
                                                Итого: <?= number_format($order['total_amount'], 2) ?> руб.
                                            </h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle"></i> Сохранить изменения
                            </button>
                            <a href="index.php?controller=order&action=show&id=<?= $order['id'] ?>" 
                               class="btn btn-primary">
                                <i class="bi bi-eye"></i> Просмотр заказа
                            </a>
                            <a href="index.php?controller=order&action=index" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Отмена
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelector('form').addEventListener('submit', function(e) {
            const totalAmount = document.getElementById('total_amount').value;
            const status = document.getElementById('status').value;
            
            if (totalAmount <= 0) {
                e.preventDefault();
                alert('Сумма заказа должна быть больше 0');
                return false;
            }
            
            const originalStatus = "<?= $order['status'] ?>";
            if (originalStatus === 'completed' && status !== 'completed') {
                const confirmChange = confirm('Заказ уже завершен. Изменение статуса может повлиять на учет. Продолжить?');
                if (!confirmChange) {
                    e.preventDefault();
                    return false;
                }
            }
            
            if (originalStatus === 'cancelled' && status !== 'cancelled') {
                const confirmChange = confirm('Заказ отменен. Восстановление заказа может повлиять на учет. Продолжить?');
                if (!confirmChange) {
                    e.preventDefault();
                    return false;
                }
            }
            
            return confirm('Сохранить изменения в заказе?');
        });
    </script>
</body>
</html>