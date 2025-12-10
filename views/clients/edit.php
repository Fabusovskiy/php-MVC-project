<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактировать клиента</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
</head>
<body>
    
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="mb-0">
                                <i class="bi bi-person-gear"></i> Редактировать клиента
                            </h4>
                            <a href="index.php?controller=client&action=index" class="btn btn-sm btn-secondary">
                                <i class="bi bi-arrow-left"></i> Назад
                            </a>
                        </div>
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
                            <form action="index.php?controller=client&action=edit&id=<?= $client['id'] ?>" method="POST" id="editForm">
                                <?php if (!empty($errors)): ?>
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            <?php foreach ($errors as $error): ?>
                                                <li><?= htmlspecialchars($error) ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                <?php endif; ?>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="first_name" class="form-label">
                                            <i class="bi bi-person"></i> Имя *
                                        </label>
                                        <input type="text" class="form-control" id="first_name" name="first_name" 
                                               value="<?= htmlspecialchars($client['first_name']) ?>"
                                               required maxlength="100" placeholder="Введите имя">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="last_name" class="form-label">
                                            <i class="bi bi-person"></i> Фамилия *
                                        </label>
                                        <input type="text" class="form-control" id="last_name" name="last_name" 
                                               value="<?= htmlspecialchars($client['last_name']) ?>"
                                               required maxlength="100" placeholder="Введите фамилию">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">
                                            <i class="bi bi-envelope"></i> Email
                                        </label>
                                        <input type="email" class="form-control" id="email" name="email" 
                                               value="<?= htmlspecialchars($client['email'] ?? '') ?>"
                                               maxlength="150" placeholder="email@example.com">
                                        <div class="form-text">Будет использован для входа в систему</div>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="phone" class="form-label">
                                            <i class="bi bi-telephone"></i> Телефон
                                        </label>
                                        <input type="text" class="form-control" id="phone" name="phone" 
                                               value="<?= htmlspecialchars($client['phone'] ?? '') ?>"
                                               maxlength="20" placeholder="+7 (999) 123-45-67">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="address" class="form-label">
                                        <i class="bi bi-geo-alt"></i> Адрес
                                    </label>
                                    <textarea class="form-control" id="address" name="address" 
                                              rows="3" placeholder="Введите адрес доставки"><?= htmlspecialchars($client['address'] ?? '') ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="registration_date" class="form-label">
                                        <i class="bi bi-calendar"></i> Дата регистрации *
                                    </label>
                                    <input type="date" class="form-control" id="registration_date" name="registration_date" 
                                           value="<?= htmlspecialchars($client['registration_date']) ?>"
                                           required>
                                    <div class="form-text">Дата, когда клиент зарегистрировался</div>
                                </div>

                                <div class="mb-3">
                                    <div class="alert alert-info">
                                        <i class="bi bi-info-circle"></i> 
                                        ID клиента: <strong><?= $client['id'] ?></strong><br>
                                        Заказов: <span class="badge bg-info"><?= $client['order_count'] ?? 0 ?></span><br>
                                        Общая сумма заказов: <strong><?= number_format($client['total_spent'] ?? 0, 2) ?> руб.</strong>
                                    </div>
                                </div>

                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-check-circle"></i> Обновить данные
                                    </button>
                                    <button type="reset" class="btn btn-warning">
                                        <i class="bi bi-arrow-clockwise"></i> Сбросить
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
        document.getElementById('editForm').addEventListener('submit', function(e) {
            const firstName = document.getElementById('first_name').value.trim();
            const lastName = document.getElementById('last_name').value.trim();
            const email = document.getElementById('email').value.trim();
            
            if (!firstName || !lastName) {
                e.preventDefault();
                alert('Имя и фамилия обязательны для заполнения');
                return false;
            }
            
            if (email && !isValidEmail(email)) {
                e.preventDefault();
                alert('Введите корректный email адрес');
                return false;
            }
            
            return true;
        });
        
        function isValidEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }
    </script>
</body>
</html>