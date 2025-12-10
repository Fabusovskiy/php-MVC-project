<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Товары</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <style>
        .product-card {
            transition: all 0.3s;
            height: 100%;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .stock-low { color: #dc3545; }
        .stock-medium { color: #ffc107; }
        .stock-high { color: #198754; }
        .price-tag {
            font-size: 1.25rem;
            font-weight: bold;
            color: #198754;
        }
        .modal-product-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            background: linear-gradient(45deg, #f8f9fa, #e9ecef);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6c757d;
        }
    </style>
</head>
<body>
    
    <div class="container-fluid mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1><i class="bi bi-box"></i> Товары</h1>
                <p class="text-muted">Управление товарами магазина</p>
            </div>
            <div>
                <a href="index.php?controller=product&action=create" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Добавить товар
                </a>
            </div>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Операция выполнена успешно!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Фильтры -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <input type="hidden" name="controller" value="product">
                    <input type="hidden" name="action" value="index">
                    
                    <div class="col-md-3">
                        <label class="form-label">Поиск</label>
                        <input type="text" class="form-control" name="search" 
                               value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                               placeholder="Название товара...">
                    </div>
                    
                    <div class="col-md-2">
                        <label class="form-label">Категория</label>
                        <select class="form-select" name="category_id">
                            <option value="">Все категории</option>
                            <?php foreach ($categories as $category): ?>
                                <?php
                                $cat_id = $category['id'] ?? 0;
                                $cat_name = !empty(trim($category['name'] ?? '')) ? htmlspecialchars($category['name']) : 'Без названия';
                                ?>
                                <option value="<?= $cat_id ?>"
                                        <?= ($_GET['category_id'] ?? '') == $cat_id ? 'selected' : '' ?>>
                                    <?= $cat_name ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-2">
                        <label class="form-label">Поставщик</label>
                        <select class="form-select" name="supplier_id">
                            <option value="">Все поставщики</option>
                            <?php foreach ($suppliers as $supplier): ?>
                                <?php
                                $sup_id = $supplier['id'] ?? 0;
                                $sup_name = !empty(trim($supplier['name'] ?? '')) ? htmlspecialchars($supplier['name']) : 'Без названия';
                                ?>
                                <option value="<?= $sup_id ?>"
                                        <?= ($_GET['supplier_id'] ?? '') == $sup_id ? 'selected' : '' ?>>
                                    <?= $sup_name ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-2">
                        <label class="form-label">Наличие</label>
                        <select class="form-select" name="stock">
                            <option value="">Все</option>
                            <option value="in_stock" <?= ($_GET['stock'] ?? '') == 'in_stock' ? 'selected' : '' ?>>В наличии</option>
                            <option value="low_stock" <?= ($_GET['stock'] ?? '') == 'low_stock' ? 'selected' : '' ?>>Мало осталось</option>
                            <option value="out_of_stock" <?= ($_GET['stock'] ?? '') == 'out_of_stock' ? 'selected' : '' ?>>Нет в наличии</option>
                        </select>
                    </div>
                    
                    <div class="col-md-3">
                        <label class="form-label">Сортировка</label>
                        <select class="form-select" name="sort">
                            <option value="">По умолчанию</option>
                            <option value="name_asc" <?= ($_GET['sort'] ?? '') == 'name_asc' ? 'selected' : '' ?>>По имени (А-Я)</option>
                            <option value="name_desc" <?= ($_GET['sort'] ?? '') == 'name_desc' ? 'selected' : '' ?>>По имени (Я-А)</option>
                            <option value="price_asc" <?= ($_GET['sort'] ?? '') == 'price_asc' ? 'selected' : '' ?>>По цене (дешевые)</option>
                            <option value="price_desc" <?= ($_GET['sort'] ?? '') == 'price_desc' ? 'selected' : '' ?>>По цене (дорогие)</option>
                            <option value="stock_asc" <?= ($_GET['sort'] ?? '') == 'stock_asc' ? 'selected' : '' ?>>По остатку (меньше)</option>
                            <option value="stock_desc" <?= ($_GET['sort'] ?? '') == 'stock_desc' ? 'selected' : '' ?>>По остатку (больше)</option>
                        </select>
                    </div>
                    
                    <div class="col-md-12 d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-funnel"></i> Применить фильтры
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Карточки товаров -->
        <div class="row">
            <?php if (empty($products)): ?>
                <div class="col-12">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> Товары не найдены
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($products as $product): ?>
                <?php
                $id = $product['id'] ?? 0;
                $name = !empty(trim($product['name'] ?? '')) ? htmlspecialchars($product['name']) : 'Без названия';
                $price = $product['price'] ?? 0;
                $category_name = !empty(trim($product['category_name'] ?? '')) ? htmlspecialchars($product['category_name']) : 'Без категории';
                $supplier_name = !empty(trim($product['supplier_name'] ?? '')) ? htmlspecialchars($product['supplier_name']) : 'Без поставщика';
                $stock_quantity = $product['stock_quantity'] ?? 0;
                $created_at = $product['created_at'] ?? date('Y-m-d');
                $description = !empty(trim($product['description'] ?? '')) ? htmlspecialchars($product['description']) : '';
                ?>
                <div class="col-md-4 mb-4">
                    <div class="card product-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <h5 class="card-title mb-0"><?= $name ?></h5>
                                <span class="price-tag">
                                    <?= number_format($price, 2) ?> руб.
                                </span>
                            </div>
                            
                            <div class="mb-3">
                                <span class="badge bg-info"><?= $category_name ?></span>
                                <span class="badge bg-secondary"><?= $supplier_name ?></span>
                            </div>
                            
                            <div class="mb-3">
                                <p class="card-text text-muted mb-2">
                                    <small>ID: <?= $id ?></small>
                                </p>
                                <p class="card-text">
                                    <?php if ($stock_quantity <= 10): ?>
                                        <span class="stock-low">
                                            <i class="bi bi-exclamation-triangle"></i> Осталось мало: <?= $stock_quantity ?> шт.
                                        </span>
                                    <?php elseif ($stock_quantity <= 50): ?>
                                        <span class="stock-medium">
                                            <i class="bi bi-check-circle"></i> В наличии: <?= $stock_quantity ?> шт.
                                        </span>
                                    <?php else: ?>
                                        <span class="stock-high">
                                            <i class="bi bi-check-circle-fill"></i> В наличии: <?= $stock_quantity ?> шт.
                                        </span>
                                    <?php endif; ?>
                                </p>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <?= date('d.m.Y', strtotime($created_at)) ?>
                                </small>
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-primary btn-view-product" 
                                            data-id="<?= $id ?>"
                                            data-name="<?= $name ?>"
                                            data-price="<?= number_format($price, 2) ?>"
                                            data-category="<?= $category_name ?>"
                                            data-supplier="<?= $supplier_name ?>"
                                            data-stock="<?= $stock_quantity ?>"
                                            data-description="<?= $description ?>"
                                            data-created="<?= date('d.m.Y', strtotime($created_at)) ?>"
                                            title="Просмотр">
                                        <i class="bi bi-eye"></i> Подробнее
                                    </button>
                                    <a href="index.php?controller=product&action=edit&id=<?= $id ?>" 
                                       class="btn btn-outline-warning" title="Редактировать">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="index.php?controller=product&action=delete&id=<?= $id ?>" 
                                       class="btn btn-outline-danger" title="Удалить"
                                       onclick="return confirm('Удалить товар?')">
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

    </div>

    <!-- Модальное окно для просмотра товара -->
    <div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="productModalLabel">
                        <i class="bi bi-box"></i> <span id="modalProductName"></span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="modal-product-img mb-3">
                                <i class="bi bi-box display-4 text-muted"></i>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="row mb-3">
                                <div class="col-6">
                                    <p><strong>ID:</strong> <span id="modalProductId"></span></p>
                                    <p><strong>Категория:</strong> <span id="modalProductCategory" class="badge bg-info"></span></p>
                                    <p><strong>Поставщик:</strong> <span id="modalProductSupplier" class="badge bg-secondary"></span></p>
                                </div>
                                <div class="col-6">
                                    <p><strong>Цена:</strong> <span id="modalProductPrice" class="text-success fw-bold"></span> руб.</p>
                                    <p><strong>На складе:</strong> <span id="modalProductStock"></span> шт.</p>
                                    <p><strong>Дата добавления:</strong> <span id="modalProductCreated"></span></p>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <strong>Описание товара:</strong>
                                <div id="modalProductDescription" class="border rounded p-3 bg-light mt-2">
                                    Описание отсутствует
                                </div>
                            </div>
                            
                            <div class="alert" id="modalStockAlert">
                                <i class="bi bi-info-circle"></i> <span id="modalStockMessage"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                    <a href="#" id="modalEditBtn" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Редактировать
                    </a>
                    <a href="#" id="modalDeleteBtn" class="btn btn-danger" onclick="return confirm('Удалить товар?')">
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

        // Обработка кнопки "Подробнее" для товаров
        document.querySelectorAll('.btn-view-product').forEach(button => {
            button.addEventListener('click', function() {
                const productId = this.getAttribute('data-id');
                const productName = this.getAttribute('data-name');
                const productPrice = this.getAttribute('data-price');
                const productCategory = this.getAttribute('data-category');
                const productSupplier = this.getAttribute('data-supplier');
                const productStock = this.getAttribute('data-stock');
                const productDescription = this.getAttribute('data-description');
                const productCreated = this.getAttribute('data-created');
                
                // Заполняем модальное окно данными
                document.getElementById('modalProductName').textContent = productName;
                document.getElementById('modalProductId').textContent = productId;
                document.getElementById('modalProductPrice').textContent = productPrice;
                document.getElementById('modalProductCategory').textContent = productCategory;
                document.getElementById('modalProductSupplier').textContent = productSupplier;
                document.getElementById('modalProductStock').textContent = productStock;
                document.getElementById('modalProductCreated').textContent = productCreated;
                
                // Описание товара
                const descriptionElement = document.getElementById('modalProductDescription');
                if (productDescription && productDescription.trim() !== '') {
                    descriptionElement.textContent = productDescription;
                    descriptionElement.style.display = 'block';
                } else {
                    descriptionElement.textContent = 'Описание отсутствует';
                    descriptionElement.style.display = 'block';
                }
                
                // Статус запаса
                const stockAlert = document.getElementById('modalStockAlert');
                const stockMessage = document.getElementById('modalStockMessage');
                const stock = parseInt(productStock);
                
                if (stock <= 10) {
                    stockAlert.className = 'alert alert-danger';
                    stockMessage.textContent = 'Критический уровень запаса! Требуется срочное пополнение.';
                } else if (stock <= 50) {
                    stockAlert.className = 'alert alert-warning';
                    stockMessage.textContent = 'Средний уровень запаса. Рекомендуется пополнение.';
                } else {
                    stockAlert.className = 'alert alert-success';
                    stockMessage.textContent = 'Высокий уровень запаса.';
                }
                
                // Ссылки на редактирование и удаление
                document.getElementById('modalEditBtn').href = `index.php?controller=product&action=edit&id=${productId}`;
                document.getElementById('modalDeleteBtn').href = `index.php?controller=product&action=delete&id=${productId}`;
                
                // Показываем модальное окно
                const modal = new bootstrap.Modal(document.getElementById('productModal'));
                modal.show();
            });
        });
    </script>
</body>
</html>