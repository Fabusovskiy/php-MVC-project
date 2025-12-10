<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактировать поставщика</title>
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
                                <i class="bi bi-truck"></i> Редактировать поставщика
                            </h4>
                            <a href="index.php?controller=supplier&action=index" class="btn btn-sm btn-secondary">
                                <i class="bi bi-arrow-left"></i> Назад
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if (!$supplier): ?>
                            <div class="alert alert-danger">
                                Поставщик не найден
                            </div>
                            <a href="index.php?controller=supplier&action=index" class="btn btn-primary">
                                Вернуться к списку
                            </a>
                        <?php else: ?>
                            <?php
                            // Извлекаем данные с защитой от неопределенных ключей
                            $id = $supplier['id'] ?? 0;
                            $name = $supplier['name'] ?? '';
                            $contact_person = $supplier['contact_person'] ?? '';
                            $phone = $supplier['phone'] ?? '';
                            $email = $supplier['email'] ?? '';
                            $address = $supplier['address'] ?? '';
                            $product_count = $supplier['product_count'] ?? 0;
                            ?>
                            
                            <!-- ИЗМЕНЕНИЕ: используем action=edit вместо update -->
                            <form action="index.php?controller=supplier&action=edit&id=<?= $id ?>" method="POST" id="editForm">
                                <?php if (!empty($errors)): ?>
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            <?php foreach ($errors as $error): ?>
                                                <li><?= htmlspecialchars($error) ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                <?php endif; ?>

                                <div class="mb-3">
                                    <label for="name" class="form-label">
                                        <i class="bi bi-building"></i> Название компании *
                                    </label>
                                    <input type="text" class="form-control" id="name" name="name" 
                                           value="<?= htmlspecialchars($name) ?>"
                                           required maxlength="200" placeholder="Введите название компании">
                                    <div class="form-text">Официальное название поставщика</div>
                                </div>

                                <div class="mb-3">
                                    <label for="contact_person" class="form-label">
                                        <i class="bi bi-person"></i> Контактное лицо
                                    </label>
                                    <input type="text" class="form-control" id="contact_person" name="contact_person" 
                                           value="<?= htmlspecialchars($contact_person) ?>"
                                           maxlength="100" placeholder="ФИО контактного лица">
                                    <div class="form-text">Кому звонить по вопросам поставок</div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="phone" class="form-label">
                                            <i class="bi bi-telephone"></i> Телефон
                                        </label>
                                        <input type="text" class="form-control" id="phone" name="phone" 
                                               value="<?= htmlspecialchars($phone) ?>"
                                               maxlength="20" placeholder="+7 (999) 123-45-67">
                                        <div class="form-text">Контактный телефон</div>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">
                                            <i class="bi bi-envelope"></i> Email
                                        </label>
                                        <input type="email" class="form-control" id="email" name="email" 
                                               value="<?= htmlspecialchars($email) ?>"
                                               maxlength="100" placeholder="supplier@example.com">
                                        <div class="form-text">Электронная почта</div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="address" class="form-label">
                                        <i class="bi bi-geo-alt"></i> Адрес
                                    </label>
                                    <textarea class="form-control" id="address" name="address" 
                                              rows="3" placeholder="Введите адрес поставщика"><?= htmlspecialchars($address) ?></textarea>
                                    <div class="form-text">Юридический или фактический адрес</div>
                                </div>

                                <div class="mb-3">
                                    <div class="alert alert-info">
                                        <i class="bi bi-info-circle"></i> 
                                        ID поставщика: <strong><?= $id ?></strong><br>
                                        Количество товаров: <span class="badge bg-info"><?= $product_count ?></span><br>
                                        <?php if ($product_count > 0): ?>
                                            <small class="text-muted">Изменение информации может повлиять на связанные товары</small>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-check-circle"></i> Сохранить изменения
                                    </button>
                                    <button type="reset" class="btn btn-warning">
                                        <i class="bi bi-arrow-clockwise"></i> Сбросить
                                    </button>
                                    <a href="index.php?controller=supplier&action=index" class="btn btn-secondary">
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
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            
            if (!name) {
                e.preventDefault();
                alert('Название компании обязательно для заполнения');
                return false;
            }
            
            if (email && !isValidEmail(email)) {
                e.preventDefault();
                alert('Введите корректный email адрес');
                return false;
            }
            
            const productCount = <?= $product_count ?>;
            if (productCount > 0) {
                return confirm('У поставщика есть связанные товары. Сохранить изменения?');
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