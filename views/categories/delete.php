<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Удалить категорию</title>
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
                        <h4 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Удалить категорию</h4>
                    </div>
                    <div class="card-body">
                        <?php if (!$category): ?>
                            <div class="alert alert-danger">
                                Категория не найдена
                            </div>
                            <a href="index.php?controller=category&action=index" class="btn btn-primary">
                                Вернуться к списку
                            </a>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                <h5><i class="bi bi-exclamation-triangle-fill"></i> Внимание!</h5>
                                <p>Вы собираетесь удалить категорию:</p>
                                <div class="alert alert-info">
                                    <strong>Название:</strong> <?= htmlspecialchars($category['name']) ?><br>
                                    <strong>ID:</strong> <?= $category['id'] ?><br>
                                    <?php if (!empty($category['description'])): ?>
                                        <strong>Описание:</strong> <?= htmlspecialchars($category['description']) ?>
                                    <?php endif; ?>
                                </div>
                                
                                <?php if (($category['product_count'] ?? 0) > 0): ?>
                                    <div class="alert alert-danger">
                                        <i class="bi bi-exclamation-octagon"></i>
                                        <strong>В этой категории есть товары!</strong><br>
                                        Количество товаров: <?= $category['product_count'] ?><br>
                                        Удаление категории приведет к удалению всех связанных товаров.
                                    </div>
                                <?php endif; ?>
                            </div>

                            <form action="index.php?controller=category&action=delete&id=<?= $category['id'] ?>" method="POST" id="deleteForm">
                                <div class="mb-3">
                                    <label for="confirmation" class="form-label">
                                        Для подтверждения удаления введите название категории:
                                    </label>
                                    <input type="text" class="form-control" id="confirmation" 
                                           name="confirmation" placeholder="Введите название категории" required>
                                    <div class="form-text">Введите точно: <strong><?= htmlspecialchars($category['name']) ?></strong></div>
                                </div>

                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <button type="submit" class="btn btn-danger">
                                        <i class="bi bi-trash"></i> Удалить категорию
                                    </button>
                                    <a href="index.php?controller=category&action=index" class="btn btn-secondary">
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
            const categoryName = "<?= addslashes($category['name']) ?>";
            
            if (confirmation !== categoryName) {
                e.preventDefault();
                alert('Название категории введено неверно!');
                return false;
            }
            
            const hasProducts = <?= ($category['product_count'] ?? 0) > 0 ? 'true' : 'false' ?>;
            if (hasProducts) {
                const confirmDelete = confirm('ВНИМАНИЕ! В этой категории есть товары. Все товары будут удалены. Продолжить?');
                if (!confirmDelete) {
                    e.preventDefault();
                    return false;
                }
            }
            
            return confirm('Вы уверены, что хотите удалить эту категорию?');
        });
    </script>
</body>
</html>