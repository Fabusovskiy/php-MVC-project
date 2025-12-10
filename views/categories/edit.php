<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактировать категорию</title>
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
                                <i class="bi bi-pencil"></i> Редактировать категорию
                            </h4>
                            <a href="index.php?controller=category&action=index" class="btn btn-sm btn-secondary">
                                <i class="bi bi-arrow-left"></i> Назад
                            </a>
                        </div>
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
                            <?php
                            // Извлекаем данные с защитой от неопределенных ключей
                            $id = $category['id'] ?? 0;
                            $name = $category['name'] ?? '';
                            $description = $category['description'] ?? '';
                            ?>
                            
                            <!-- ИСПРАВЛЕНО: используем action=edit вместо update -->
                            <form action="index.php?controller=category&action=edit&id=<?= $id ?>" method="POST" id="editForm">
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
                                        <i class="bi bi-card-heading"></i> Название категории *
                                    </label>
                                    <input type="text" class="form-control" id="name" name="name" 
                                           value="<?= htmlspecialchars($name) ?>"
                                           required maxlength="100" placeholder="Введите название категории">
                                    <div class="form-text">Максимум 100 символов</div>
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">
                                        <i class="bi bi-text-paragraph"></i> Описание
                                    </label>
                                    <textarea class="form-control" id="description" name="description" 
                                              rows="4" placeholder="Введите описание категории"><?= htmlspecialchars($description) ?></textarea>
                                    <div class="form-text">Опишите категорию для лучшего понимания</div>
                                </div>

                                <div class="mb-3">
                                    <div class="alert alert-info">
                                        <i class="bi bi-info-circle"></i> 
                                        ID категории: <strong><?= $id ?></strong>
                                    </div>
                                </div>

                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-check-circle"></i> Обновить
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
        document.getElementById('editForm').addEventListener('submit', function(e) {
            const name = document.getElementById('name').value.trim();
            if (!name) {
                e.preventDefault();
                alert('Пожалуйста, введите название категории');
                return false;
            }
            return true;
        });
    </script>
</body>
</html>