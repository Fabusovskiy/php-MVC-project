<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Удалить клиента</title>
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
                        <h4 class="mb-0"><i class="bi bi-person-x"></i> Удалить клиента</h4>
                    </div>
                    <div class="card-body">
                        <?php if (!$client): ?>
                            <div class="alert alert-danger">
                                Клиент не найден
                            </div>
                            <a href="index.php?controller=client&action=index" class="btn btn-primary">
                                Вернуться к списку
                            </a>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                <h5><i class="bi bi-exclamation-triangle-fill"></i> Внимание!</h5>
                                <p>Вы собираетесь удалить клиента:</p>
                                <div class="alert alert-info">
                                    <strong>Клиент:</strong> <?= htmlspecialchars($client['last_name']) ?> <?= htmlspecialchars($client['first_name']) ?><br>
                                    <strong>ID:</strong> <?= $client['id'] ?><br>
                                    <?php if ($client['email']): ?>
                                        <strong>Email:</strong> <?= htmlspecialchars($client['email']) ?><br>
                                    <?php endif; ?>
                                    <?php if ($client['phone']): ?>
                                        <strong>Телефон:</strong> <?= htmlspecialchars($client['phone']) ?>
                                    <?php endif; ?>
                                </div>
                                
                                <?php if (($client['order_count'] ?? 0) > 0): ?>
                                    <div class="alert alert-danger">
                                        <i class="bi bi-exclamation-octagon"></i>
                                        <strong>У клиента есть активные заказы!</strong><br>
                                        Количество заказов: <?= $client['order_count'] ?><br>
                                        Общая сумма заказов: <?= number_format($client['total_spent'] ?? 0, 2) ?> руб.<br>
                                        Удаление клиента приведет к удалению всех его заказов.
                                    </div>
                                <?php endif; ?>
                            </div>

                            <form action="index.php?controller=client&action=delete&id=<?= $client['id'] ?>" method="POST" id="deleteForm">
                                <div class="mb-3">
                                    <label for="confirmation" class="form-label">
                                        Для подтверждения удаления введите email клиента:
                                    </label>
                                    <input type="text" class="form-control" id="confirmation" 
                                           name="confirmation" placeholder="Введите email клиента">
                                    <div class="form-text">
                                        <?php if ($client['email']): ?>
                                            Введите: <strong><?= htmlspecialchars($client['email']) ?></strong>
                                        <?php else: ?>
                                            У клиента нет email. Введите "ПОДТВЕРЖДАЮ" для удаления.
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <?php if (($client['order_count'] ?? 0) > 0): ?>
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="delete_orders" name="delete_orders" required>
                                    <label class="form-check-label text-danger" for="delete_orders">
                                        <i class="bi bi-exclamation-triangle"></i>
                                        Я понимаю, что все заказы клиента будут удалены
                                    </label>
                                </div>
                                <?php endif; ?>

                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <button type="submit" class="btn btn-danger">
                                        <i class="bi bi-trash"></i> Удалить клиента
                                    </button>
                                    <a href="index.php?controller=client&action=index" class="btn btn-secondary">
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
            const clientEmail = "<?= addslashes($client['email'] ?? '') ?>";
            const hasOrders = <?= ($client['order_count'] ?? 0) > 0 ? 'true' : 'false' ?>;
            
            let isValid = false;
            
            if (clientEmail) {
                // Если есть email, проверяем совпадение
                isValid = confirmation === clientEmail;
            } else {
                // Если нет email, принимаем любое подтверждение
                isValid = confirmation.toUpperCase() === "ПОДТВЕРЖДАЮ";
            }
            
            if (!isValid) {
                e.preventDefault();
                if (clientEmail) {
                    alert('Email клиента введен неверно!');
                } else {
                    alert('Введите "ПОДТВЕРЖДАЮ" для удаления клиента без email');
                }
                return false;
            }
            
            if (hasOrders) {
                const deleteOrders = document.getElementById('delete_orders');
                if (!deleteOrders || !deleteOrders.checked) {
                    e.preventDefault();
                    alert('Необходимо подтвердить удаление заказов');
                    return false;
                }
                
                const confirmDelete = confirm('ВНИМАНИЕ! Все заказы клиента будут удалены. Это действие нельзя отменить. Продолжить?');
                if (!confirmDelete) {
                    e.preventDefault();
                    return false;
                }
            }
            
            return confirm('Вы уверены, что хотите удалить этого клиента?');
        });
    </script>
</body>
</html>