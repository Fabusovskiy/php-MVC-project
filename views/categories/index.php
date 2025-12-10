<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Категории товаров</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <style>
        .card-category {
            transition: transform 0.3s, box-shadow 0.3s;
            height: 100%;
        }
        .card-category:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .badge-count {
            font-size: 0.8em;
            background-color: #6c757d;
        }
        .modal-category-img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
            background: linear-gradient(45deg, #6f42c1, #6610f2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }
    </style>
</head>
<body>
    
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1><i class="bi bi-tags"></i> Категории товаров</h1>
                <p class="text-muted">Управление категориями товаров</p>
            </div>
            <a href="index.php?controller=category&action=create" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Добавить категорию
            </a>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Операция выполнена успешно!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                Не удалось выполнить операцию. Возможно, в категории есть товары.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <?php if (empty($categories)): ?>
                <div class="col-12">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> Категории еще не добавлены.
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($categories as $category): ?>
                <?php
                $id = $category['id'] ?? 0;
                $name = !empty(trim($category['name'] ?? '')) ? htmlspecialchars($category['name']) : 'Без названия';
                $description = !empty(trim($category['description'] ?? '')) ? htmlspecialchars($category['description']) : 'Описание отсутствует';
                $product_count = $category['product_count'] ?? 0;
                ?>
                <div class="col-md-4 mb-4">
                    <div class="card card-category border">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <h5 class="card-title mb-0"><?= $name ?></h5>
                                <span class="badge badge-count bg-secondary">
                                    <?= $product_count ?> товаров
                                </span>
                            </div>
                            <p class="card-text text-muted">
                                <?= $description ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    ID: <?= $id ?>
                                </small>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-outline-primary btn-view-category"
                                            data-id="<?= $id ?>"
                                            data-name="<?= $name ?>"
                                            data-description="<?= $description ?>"
                                            data-product-count="<?= $product_count ?>">
                                        <i class="bi bi-eye"></i> Подробнее
                                    </button>
                                    <a href="index.php?controller=category&action=edit&id=<?= $id ?>" 
                                       class="btn btn-sm btn-outline-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="index.php?controller=category&action=delete&id=<?= $id ?>" 
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Удалить категорию?')">
                                        <i class="bi bi-trash"></i>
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
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Статистика</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 text-center">
                        <div class="display-6 text-primary">
                            <?= count($categories) ?>
                        </div>
                        <div class="text-muted">Всего категорий</div>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="display-6 text-success">
                            <?php 
                            $totalProducts = 0;
                            foreach ($categories as $category) {
                                $totalProducts += $category['product_count'] ?? 0;
                            }
                            echo $totalProducts;
                            ?>
                        </div>
                        <div class="text-muted">Всего товаров</div>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="display-6 text-warning">
                            <?php 
                            $categoriesWithProducts = 0;
                            foreach ($categories as $category) {
                                if (($category['product_count'] ?? 0) > 0) {
                                    $categoriesWithProducts++;
                                }
                            }
                            echo $categoriesWithProducts;
                            ?>
                        </div>
                        <div class="text-muted">Категорий с товарами</div>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="display-6 text-info">
                            <?php 
                            $categoriesWithoutProducts = 0;
                            foreach ($categories as $category) {
                                if (($category['product_count'] ?? 0) == 0) {
                                    $categoriesWithoutProducts++;
                                }
                            }
                            echo $categoriesWithoutProducts;
                            ?>
                        </div>
                        <div class="text-muted">Пустых категорий</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Модальное окно для просмотра категории -->
    <div class="modal fade" id="categoryModal" tabindex="-1" aria-labelledby="categoryModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="categoryModalLabel">
                        <i class="bi bi-tags"></i> <span id="modalCategoryName"></span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="modal-category-img mb-3">
                        <i class="bi bi-tags display-4"></i>
                    </div>
                    
                    <div class="mb-3">
                        <p><strong>ID категории:</strong> <span id="modalCategoryId" class="badge bg-secondary"></span></p>
                        <p><strong>Количество товаров:</strong> 
                            <span id="modalCategoryProductCount" class="badge bg-primary"></span>
                        </p>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Описание категории:</strong>
                        <div id="modalCategoryDescription" class="border rounded p-3 bg-light mt-2">
                            Описание отсутствует
                        </div>
                    </div>
                    
                    <div class="alert" id="modalCategoryAlert">
                        <i class="bi bi-info-circle"></i> <span id="modalCategoryMessage"></span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                    <a href="#" id="modalCategoryEditBtn" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Редактировать
                    </a>
                    <a href="#" id="modalCategoryDeleteBtn" class="btn btn-danger" onclick="return confirm('Удалить категорию?')">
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

        // Обработка кнопки "Подробнее" для категорий
        document.querySelectorAll('.btn-view-category').forEach(button => {
            button.addEventListener('click', function() {
                const categoryId = this.getAttribute('data-id');
                const categoryName = this.getAttribute('data-name');
                const categoryDescription = this.getAttribute('data-description');
                const productCount = this.getAttribute('data-product-count');
                
                // Заполняем модальное окно данными
                document.getElementById('modalCategoryName').textContent = categoryName;
                document.getElementById('modalCategoryId').textContent = categoryId;
                document.getElementById('modalCategoryProductCount').textContent = productCount + ' товаров';
                
                // Описание категории
                const descriptionElement = document.getElementById('modalCategoryDescription');
                if (categoryDescription && categoryDescription.trim() !== '' && categoryDescription !== 'Описание отсутствует') {
                    descriptionElement.textContent = categoryDescription;
                    descriptionElement.style.display = 'block';
                } else {
                    descriptionElement.textContent = 'Описание отсутствует';
                    descriptionElement.style.display = 'block';
                }
                
                // Статус категории
                const categoryAlert = document.getElementById('modalCategoryAlert');
                const categoryMessage = document.getElementById('modalCategoryMessage');
                const count = parseInt(productCount);
                
                if (count === 0) {
                    categoryAlert.className = 'alert alert-warning';
                    categoryMessage.textContent = 'В этой категории пока нет товаров.';
                } else if (count <= 5) {
                    categoryAlert.className = 'alert alert-info';
                    categoryMessage.textContent = 'Категория содержит небольшое количество товаров.';
                } else {
                    categoryAlert.className = 'alert alert-success';
                    categoryMessage.textContent = 'Категория содержит достаточное количество товаров.';
                }
                
                // Ссылки на редактирование и удаление
                document.getElementById('modalCategoryEditBtn').href = `index.php?controller=category&action=edit&id=${categoryId}`;
                document.getElementById('modalCategoryDeleteBtn').href = `index.php?controller=category&action=delete&id=${categoryId}`;
                
                // Показываем модальное окно
                const modal = new bootstrap.Modal(document.getElementById('categoryModal'));
                modal.show();
            });
        });
    </script>
</body>
</html>