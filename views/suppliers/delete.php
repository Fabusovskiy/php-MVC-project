<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Удалить поставщика</title>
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
                        <h4 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Удалить поставщика</h4>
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
                            <div class="alert alert-warning">
                                <h5><i class="bi bi-exclamation-triangle-fill"></i> Внимание!</h5>
                                <p>Вы собираетесь удалить поставщика:</p>
                                <div class="alert alert-info">
                                    <strong>Компания:</strong> <?= htmlspecialchars($supplier['name']) ?><br>
                                    <strong>ID:</strong> <?= $supplier['id'] ?><br>
                                    <?php if ($supplier['contact_person']): ?>
                                        <strong>Контактное лицо:</strong> <?= htmlspecialchars($supplier['contact_person']) ?><br>
                                    <?php endif; ?>
                                    <?php if ($supplier['phone']): ?>
                                        <strong>Телефон:</strong> <?= htmlspecialchars($supplier['phone']) ?><br>
                                    <?php endif; ?>
                                    <?php if ($supplier['email']): ?>
                                        <strong>Email:</strong> <?= htmlspecialchars($supplier['email']) ?>
                                    <?php endif; ?>
                                </div>
                                
                                <?php if (($supplier['product_count'] ?? 0) > 0): ?>
                                    <div class="alert alert-danger">
                                        <i class="bi bi-exclamation-octagon"></i>
                                        <strong>У поставщика есть товары!</strong><br>
                                        Количество товаров: <?= $supplier['product_count'] ?><br>
                                        Удаление поставщика приведет к удалению всех связанных товаров.
                                    </div>
                                <?php endif; ?>
                            </div>

                            <form action="index.php?controller=supplier&action=delete&id=<?= $supplier['id'] ?>" method="POST" id="deleteForm">
                                <div class="mb-3">
                                    <label for="confirmation" class="form-label">
                                        Для подтверждения удаления введите название компании:
                                    </label>
                                    <input type="text" class="form-control" id="confirmation" 
                                           name="confirmation" placeholder="Введите название компании" required>
                                    <div class="form-text">Введите точно: <strong><?= htmlspecialchars($supplier['name']) ?></strong></div>
                                </div>

                                <?php if (($supplier['product_count'] ?? 0) > 0): ?>
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="delete_products" name="delete_products" required>
                                    <label class="form-check-label text-danger" for="delete_products">
                                        <i class="bi bi-exclamation-triangle"></i>
                                        Я понимаю, что все товары поставщика будут удалены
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
                                        <i class="bi bi-trash"></i> Удалить поставщика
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
        document.getElementById('deleteForm').addEventListener('submit', function(e) {
            const confirmation = document.getElementById('confirmation').value.trim();
            const supplierName = "<?= addslashes($supplier['name']) ?>";
            const hasProducts = <?= ($supplier['product_count'] ?? 0) > 0 ? 'true' : 'false' ?>;
            
            if (confirmation !== supplierName) {
                e.preventDefault();
                alert('Название компании введено неверно!');
                return false;
            }
            
            if (hasProducts) {
                const deleteProducts = document.getElementById('delete_products');
                if (!deleteProducts || !deleteProducts.checked) {
                    e.preventDefault();
                    alert('Необходимо подтвердить удаление товаров поставщика');
                    return false;
                }
                
                const confirmDelete = confirm('ВНИМАНИЕ! Все товары поставщика будут удалены. Это действие нельзя отменить. Продолжить?');
                if (!confirmDelete) {
                    e.preventDefault();
                    return false;
                }
            }
            
            return confirm('Вы уверены, что хотите удалить этого поставщика?');
        });
    </script>
</body>
</html>