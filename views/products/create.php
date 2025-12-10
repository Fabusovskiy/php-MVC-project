<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавить товар</title>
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
                            <h4 class="mb-0"><i class="bi bi-plus-circle"></i> Добавить товар</h4>
                            <a href="index.php?controller=product&action=index" class="btn btn-sm btn-secondary">
                                <i class="bi bi-arrow-left"></i> Назад
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="index.php?controller=product&action=create" method="POST" id="productForm">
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
                                    <i class="bi bi-card-heading"></i> Название товара *
                                </label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                                       required maxlength="200" placeholder="Введите название товара">
                                <div class="form-text">Максимум 200 символов</div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="category_id" class="form-label">
                                        <i class="bi bi-tag"></i> Категория *
                                    </label>
                                    <select class="form-control" id="category_id" name="category_id" required>
                                        <option value="">Выберите категорию</option>
                                        <?php foreach ($categories as $category): ?>
                                            <option value="<?= $category['id'] ?>"
                                                    <?= ($_POST['category_id'] ?? '') == $category['id'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($category['name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="supplier_id" class="form-label">
                                        <i class="bi bi-truck"></i> Поставщик *
                                    </label>
                                    <select class="form-control" id="supplier_id" name="supplier_id" required>
                                        <option value="">Выберите поставщика</option>
                                        <?php foreach ($suppliers as $supplier): ?>
                                            <option value="<?= $supplier['id'] ?>"
                                                    <?= ($_POST['supplier_id'] ?? '') == $supplier['id'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($supplier['name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="price" class="form-label">
                                        <i class="bi bi-currency-dollar"></i> Цена *
                                    </label>
                                    <div class="input-group">
                                        <input type="number" class="form-control" id="price" name="price" 
                                               step="0.01" min="0" 
                                               value="<?= htmlspecialchars($_POST['price'] ?? '') ?>"
                                               required placeholder="0.00">
                                        <span class="input-group-text">руб.</span>
                                    </div>
                                    <div class="form-text">Цена за единицу товара</div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="stock_quantity" class="form-label">
                                        <i class="bi bi-box"></i> Количество на складе *
                                    </label>
                                    <input type="number" class="form-control" id="stock_quantity" name="stock_quantity" 
                                           min="0" value="<?= htmlspecialchars($_POST['stock_quantity'] ?? '0') ?>"
                                           required placeholder="0">
                                    <div class="form-text">Количество товара на складе</div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">
                                    <i class="bi bi-text-paragraph"></i> Описание товара
                                </label>
                                <textarea class="form-control" id="description" name="description" 
                                          rows="4" placeholder="Введите описание товара (необязательно)"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                                <div class="form-text">Опишите характеристики товара</div>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-circle"></i> Сохранить товар
                                </button>
                                <button type="reset" class="btn btn-warning">
                                    <i class="bi bi-arrow-clockwise"></i> Сбросить
                                </button>
                                <a href="index.php?controller=product&action=index" class="btn btn-secondary">
                                    <i class="bi bi-x-circle"></i> Отмена
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('productForm').addEventListener('submit', function(e) {
            const name = document.getElementById('name').value.trim();
            const categoryId = document.getElementById('category_id').value;
            const supplierId = document.getElementById('supplier_id').value;
            const price = parseFloat(document.getElementById('price').value);
            const stock = parseInt(document.getElementById('stock_quantity').value);
            
            if (!name) {
                e.preventDefault();
                alert('Название товара обязательно для заполнения');
                return false;
            }
            
            if (!categoryId) {
                e.preventDefault();
                alert('Выберите категорию');
                return false;
            }
            
            if (!supplierId) {
                e.preventDefault();
                alert('Выберите поставщика');
                return false;
            }
            
            if (isNaN(price) || price < 0) {
                e.preventDefault();
                alert('Цена должна быть положительным числом');
                return false;
            }
            
            if (isNaN(stock) || stock < 0) {
                e.preventDefault();
                alert('Количество должно быть положительным числом или 0');
                return false;
            }
            
            return true;
        });
    </script>
</body>
</html>