<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Удалить товар</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
</head>
<body>
    <?php include 'layouts/header.php'; ?>
    
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <h4 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Удалить товар</h4>
                    </div>
                    <div class="card-body">
                        <?php if (!$product): ?>
                            <div class="alert alert-danger">
                                Товар не найден
                            </div>
                            <a href="index.php?controller=product&action=index" class="btn btn-primary">
                                Вернуться к списку
                            </a>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                <h5><i class="bi bi-exclamation-triangle-fill"></i> Внимание!</h5>
                                <p>Вы собираетесь удалить товар:</p>
                                <div class="alert alert-info">
                                    <strong>Товар:</strong> <?= htmlspecialchars($product['name']) ?><br>
                                    <strong>ID:</strong> <?= $product['id'] ?><br>
                                    <strong>Категория:</strong> <?= htmlspecialchars($product['category_name']) ?><br>
                                    <strong>Поставщик:</strong> <?= htmlspecialchars($product['supplier_name']) ?><br>
                                    <strong>Цена:</strong> <?= number_format($product['price'], 2) ?> руб.<br>
                                    <strong>На складе:</strong> <?= $product['stock_quantity'] ?> шт.
                                </div>
                                
                                <?php if (($product['order_count'] ?? 0) > 0): ?>
                                    <div class="alert alert-danger">
                                        <i class="bi bi-exclamation-octagon"></i>
                                        <strong>Этот товар есть в заказах!</strong><br>
                                        Количество заказов с этим товаром: <?= $product['order_count'] ?><br>
                                        Удаление товара может повлиять на историю заказов.
                                    </div>
                                <?php endif; ?>
                            </div>

                            <form action="index.php?controller=product&action=delete&id=<?= $product['id'] ?>" method="POST" id="deleteForm">
                                <div class="mb-3">
                                    <label for="confirmation" class="form-label">
                                        Для подтверждения удаления введите название товара:
                                    </label>
                                    <input type="text" class="form-control" id="confirmation" 
                                           name="confirmation" placeholder="Введите название товара" required>
                                    <div class="form-text">Введите точно: <strong><?= htmlspecialchars($product['name']) ?></strong></div>
                                </div>

                                <?php if (($product['order_count'] ?? 0) > 0): ?>
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="delete_orders" name="delete_orders" required>
                                    <label class="form-check-label text-danger" for="delete_orders">
                                        <i class="bi bi-exclamation-triangle"></i>
                                        Я понимаю, что товар будет удален из всех заказов
                                    </label>
                                </div>
                                <?php endif; ?>

                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="confirm_delete" name="confirm_delete" required>
                                    <label class="form-check-label text-danger" for="confirm_delete">
                                        <i class="bi bi-exclamation-triangle"></i>
                                        Я понимаю, что это действие невозможно отменить
                                    </label>
                                </div>

                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <button type="submit" class="btn btn-danger">
                                        <i class="bi bi-trash"></i> Удалить товар
                                    </button>
                                    <a href="index.php?controller=product&action=index" class="btn btn-secondary">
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
            const confirmation = document.getElementById('confirmation').value.trim();
            const productName = "<?= addslashes($product['name']) ?>";
            const hasOrders = <?= ($product['order_count'] ?? 0) > 0 ? 'true' : 'false' ?>;
            
            if (confirmation !== productName) {
                e.preventDefault();
                alert('Название товара введено неверно!');
                return false;
            }
            
            if (hasOrders) {
                const deleteOrders = document.getElementById('delete_orders');
                if (!deleteOrders.checked) {
                    e.preventDefault();
                    alert('Необходимо подтвердить удаление товара из заказов');
                    return false;
                }
                
                const confirmDelete = confirm('ВНИМАНИЕ! Товар будет удален из всех заказов. Продолжить?');
                if (!confirmDelete) {
                    e.preventDefault();
                    return false;
                }
            }
            
            const finalConfirm = confirm('Вы уверены, что хотите удалить этот товар?');
            if (!finalConfirm) {
                e.preventDefault();
                return false;
            }
            
            return true;
        });
    </script>
</body>
</html>