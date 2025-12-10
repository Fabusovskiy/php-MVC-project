<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Поставщики</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <style>
        .supplier-card {
            transition: all 0.3s;
            height: 100%;
        }
        .supplier-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .contact-info {
            font-size: 0.9rem;
        }
        .modal-supplier-img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(45deg, #fd7e14, #ffc107);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2.5rem;
            margin: 0 auto 20px;
        }
        .stat-card {
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-3px);
        }
    </style>
</head>
<body>
    
    <div class="container-fluid mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1><i class="bi bi-truck"></i> Поставщики</h1>
                <p class="text-muted">Управление поставщиками товаров</p>
            </div>
            <a href="index.php?controller=supplier&action=create" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Добавить поставщика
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
                Не удалось выполнить операцию. Возможно, у поставщика есть товары.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Поиск -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <input type="hidden" name="controller" value="supplier">
                    <input type="hidden" name="action" value="index">
                    
                    <div class="col-md-8">
                        <label class="form-label">Поиск поставщика</label>
                        <input type="text" class="form-control" name="search" 
                               value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                               placeholder="Название, контактное лицо, email, телефон...">
                    </div>
                    
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Найти
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Карточки поставщиков -->
        <div class="row">
            <?php if (empty($suppliers)): ?>
                <div class="col-12">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> Поставщики не найдены
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($suppliers as $supplier): ?>
                <?php
                $id = $supplier['id'] ?? 0;
                $name = !empty(trim($supplier['name'] ?? '')) ? htmlspecialchars($supplier['name']) : 'Без названия';
                $contact_person = !empty(trim($supplier['contact_person'] ?? '')) ? htmlspecialchars($supplier['contact_person']) : '';
                $phone = !empty(trim($supplier['phone'] ?? '')) ? htmlspecialchars($supplier['phone']) : '';
                $email = !empty(trim($supplier['email'] ?? '')) ? htmlspecialchars($supplier['email']) : '';
                $address = !empty(trim($supplier['address'] ?? '')) ? htmlspecialchars($supplier['address']) : '';
                $product_count = $supplier['product_count'] ?? 0;
                ?>
                <div class="col-md-4 mb-4">
                    <div class="card supplier-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <h5 class="card-title mb-0"><?= $name ?></h5>
                                <span class="badge bg-info">
                                    <?= $product_count ?> товаров
                                </span>
                            </div>
                            
                            <div class="contact-info mb-3">
                                <?php if ($contact_person): ?>
                                    <p class="mb-1">
                                        <i class="bi bi-person"></i> 
                                        <strong>Контактное лицо:</strong> <?= $contact_person ?>
                                    </p>
                                <?php endif; ?>
                                
                                <?php if ($phone): ?>
                                    <p class="mb-1">
                                        <i class="bi bi-telephone"></i> 
                                        <strong>Телефон:</strong> <?= $phone ?>
                                    </p>
                                <?php endif; ?>
                                
                                <?php if ($email): ?>
                                    <p class="mb-1">
                                        <i class="bi bi-envelope"></i> 
                                        <strong>Email:</strong> <?= $email ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    ID: <?= $id ?>
                                </small>
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-primary btn-view-supplier"
                                            data-id="<?= $id ?>"
                                            data-name="<?= $name ?>"
                                            data-contact="<?= $contact_person ?>"
                                            data-phone="<?= $phone ?>"
                                            data-email="<?= $email ?>"
                                            data-address="<?= $address ?>"
                                            data-products="<?= $product_count ?>"
                                            title="Просмотр">
                                        <i class="bi bi-eye"></i> Подробнее
                                    </button>
                                    <a href="index.php?controller=supplier&action=edit&id=<?= $id ?>" 
                                       class="btn btn-outline-warning" title="Редактировать">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="index.php?controller=supplier&action=delete&id=<?= $id ?>" 
                                       class="btn btn-outline-danger" title="Удалить"
                                       onclick="return confirm('Удалить поставщика?')">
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
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card stat-card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Всего поставщиков</h6>
                                <h2><?= count($suppliers) ?></h2>
                            </div>
                            <div class="display-4">
                                <i class="bi bi-truck"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card stat-card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Товаров от поставщиков</h6>
                                <h2>
                                    <?php
                                    $totalProducts = 0;
                                    foreach ($suppliers as $supplier) {
                                        $totalProducts += $supplier['product_count'] ?? 0;
                                    }
                                    echo $totalProducts;
                                    ?>
                                </h2>
                            </div>
                            <div class="display-4">
                                <i class="bi bi-box"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card stat-card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Поставщиков с товарами</h6>
                                <h2>
                                    <?php
                                    $suppliersWithProducts = 0;
                                    foreach ($suppliers as $supplier) {
                                        if (($supplier['product_count'] ?? 0) > 0) {
                                            $suppliersWithProducts++;
                                        }
                                    }
                                    echo $suppliersWithProducts;
                                    ?>
                                </h2>
                            </div>
                            <div class="display-4">
                                <i class="bi bi-person-check"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Модальное окно для просмотра поставщика -->
    <div class="modal fade" id="supplierModal" tabindex="-1" aria-labelledby="supplierModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="supplierModalLabel">
                        <i class="bi bi-truck"></i> Карточка поставщика
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="modal-supplier-img">
                                <i class="bi bi-truck"></i>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <h2 id="modalSupplierName"></h2>
                            <p class="text-muted">ID: <span id="modalSupplierId" class="badge bg-secondary"></span></p>
                            <span class="badge" id="modalSupplierStatus">Статус</span>
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-header">
                                    <h6 class="mb-0"><i class="bi bi-person-lines-fill"></i> Контактная информация</h6>
                                </div>
                                <div class="card-body">
                                    <p><strong>Название компании:</strong> <span id="modalSupplierCompany"></span></p>
                                    <p><strong>Контактное лицо:</strong> <span id="modalSupplierContact"></span></p>
                                    <p><strong>Телефон:</strong> <span id="modalSupplierPhone"></span></p>
                                    <p><strong>Email:</strong> <span id="modalSupplierEmail"></span></p>
                                    <p><strong>Адрес:</strong> <span id="modalSupplierAddress"></span></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-header">
                                    <h6 class="mb-0"><i class="bi bi-graph-up"></i> Статистика</h6>
                                </div>
                                <div class="card-body">
                                    <div class="text-center mb-3">
                                        <div class="display-4 text-primary" id="modalSupplierProductCount">0</div>
                                        <div class="text-muted">Товаров у поставщика</div>
                                    </div>
                                    
                                    <div class="progress mb-3" style="height: 20px;">
                                        <div id="modalSupplierProgressBar" class="progress-bar" 
                                             role="progressbar" style="width: 0%"></div>
                                    </div>
                                    
                                    <div class="alert" id="modalSupplierAlert">
                                        <i class="bi bi-info-circle"></i> <span id="modalSupplierMessage"></span>
                                    </div>
                                    
                                    <div class="mt-3">
                                        <p><strong>Оценка поставщика:</strong> <span id="modalSupplierRating"></span></p>
                                        <p><strong>Рекомендации:</strong> <span id="modalSupplierRecommendation"></span></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="bi bi-shield-check"></i> Информация для работы</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Срок сотрудничества:</strong> <span id="modalSupplierCooperation">Не указано</span></p>
                                    <p><strong>Уровень надежности:</strong> <span id="modalSupplierReliability">Не определен</span></p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Среднее время доставки:</strong> <span id="modalSupplierDelivery">Не указано</span></p>
                                    <p><strong>Рейтинг качества:</strong> 
                                        <span id="modalSupplierQuality" class="badge">Не определен</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Закрыть
                    </button>
                    <a href="#" id="modalSupplierEditBtn" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Редактировать
                    </a>
                    <a href="#" id="modalSupplierDeleteBtn" class="btn btn-danger" onclick="return confirm('Удалить поставщика?')">
                        <i class="bi bi-trash"></i> Удалить
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Автоматическое скрытие уведомлений
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);

        // Обработка кнопки "Подробнее" для поставщиков
        document.querySelectorAll('.btn-view-supplier').forEach(button => {
            button.addEventListener('click', function() {
                const supplierId = this.getAttribute('data-id');
                const supplierName = this.getAttribute('data-name');
                const supplierContact = this.getAttribute('data-contact');
                const supplierPhone = this.getAttribute('data-phone');
                const supplierEmail = this.getAttribute('data-email');
                const supplierAddress = this.getAttribute('data-address');
                const supplierProducts = this.getAttribute('data-products');
                
                // Заполняем модальное окно данными
                document.getElementById('modalSupplierName').textContent = supplierName;
                document.getElementById('modalSupplierCompany').textContent = supplierName;
                document.getElementById('modalSupplierId').textContent = supplierId;
                document.getElementById('modalSupplierContact').textContent = supplierContact || 'Не указано';
                document.getElementById('modalSupplierPhone').textContent = supplierPhone || 'Не указан';
                document.getElementById('modalSupplierEmail').textContent = supplierEmail || 'Не указан';
                document.getElementById('modalSupplierAddress').textContent = supplierAddress || 'Не указан';
                document.getElementById('modalSupplierProductCount').textContent = supplierProducts;
                
                // Статус поставщика
                const statusElement = document.getElementById('modalSupplierStatus');
                const productsCount = parseInt(supplierProducts);
                
                if (productsCount === 0) {
                    statusElement.className = 'badge bg-warning';
                    statusElement.textContent = 'Без товаров';
                } else if (productsCount <= 10) {
                    statusElement.className = 'badge bg-info';
                    statusElement.textContent = 'Мало товаров';
                } else {
                    statusElement.className = 'badge bg-success';
                    statusElement.textContent = 'Много товаров';
                }
                
                // Прогресс-бар
                const progressBar = document.getElementById('modalSupplierProgressBar');
                let progressWidth = 0;
                let progressClass = '';
                
                if (productsCount === 0) {
                    progressWidth = 10;
                    progressClass = 'bg-warning';
                } else if (productsCount <= 10) {
                    progressWidth = 30;
                    progressClass = 'bg-info';
                } else if (productsCount <= 50) {
                    progressWidth = 60;
                    progressClass = 'bg-primary';
                } else {
                    progressWidth = 100;
                    progressClass = 'bg-success';
                }
                
                progressBar.style.width = progressWidth + '%';
                progressBar.className = 'progress-bar ' + progressClass;
                progressBar.setAttribute('aria-valuenow', progressWidth);
                progressBar.textContent = progressWidth + '%';
                
                // Сообщение о статусе
                const supplierAlert = document.getElementById('modalSupplierAlert');
                const supplierMessage = document.getElementById('modalSupplierMessage');
                
                if (productsCount === 0) {
                    supplierAlert.className = 'alert alert-warning';
                    supplierMessage.textContent = 'У поставщика пока нет товаров. Рекомендуется добавить товары или связаться с поставщиком.';
                } else if (productsCount <= 10) {
                    supplierAlert.className = 'alert alert-info';
                    supplierMessage.textContent = 'Поставщик предоставляет небольшой ассортимент товаров.';
                } else if (productsCount <= 50) {
                    supplierAlert.className = 'alert alert-primary';
                    supplierMessage.textContent = 'Поставщик предоставляет средний ассортимент товаров.';
                } else {
                    supplierAlert.className = 'alert alert-success';
                    supplierMessage.textContent = 'Поставщик предоставляет широкий ассортимент товаров.';
                }
                
                // Рейтинг поставщика
                const ratingElement = document.getElementById('modalSupplierRating');
                if (productsCount === 0) {
                    ratingElement.textContent = '★☆☆☆☆ (Новичок)';
                    ratingElement.className = 'text-warning';
                } else if (productsCount <= 10) {
                    ratingElement.textContent = '★★☆☆☆ (Начинающий)';
                    ratingElement.className = 'text-info';
                } else if (productsCount <= 50) {
                    ratingElement.textContent = '★★★☆☆ (Стабильный)';
                    ratingElement.className = 'text-primary';
                } else {
                    ratingElement.textContent = '★★★★★ (Надежный)';
                    ratingElement.className = 'text-success';
                }
                
                // Рекомендации
                const recommendationElement = document.getElementById('modalSupplierRecommendation');
                if (productsCount === 0) {
                    recommendationElement.textContent = 'Рекомендуется уточнить наличие товаров и условия поставки.';
                } else if (productsCount <= 10) {
                    recommendationElement.textContent = 'Можно расширять сотрудничество и ассортимент.';
                } else if (productsCount <= 50) {
                    recommendationElement.textContent = 'Надежный поставщик, рекомендуется продолжать сотрудничество.';
                } else {
                    recommendationElement.textContent = 'Ключевой поставщик, рекомендуется поддерживать долгосрочные отношения.';
                }
                
                // Дополнительная информация
                const reliabilityElement = document.getElementById('modalSupplierReliability');
                const qualityElement = document.getElementById('modalSupplierQuality');
                
                if (productsCount === 0) {
                    reliabilityElement.textContent = 'Низкий';
                    reliabilityElement.className = 'text-danger';
                    qualityElement.textContent = 'Неизвестно';
                    qualityElement.className = 'badge bg-secondary';
                } else if (productsCount <= 10) {
                    reliabilityElement.textContent = 'Средний';
                    reliabilityElement.className = 'text-warning';
                    qualityElement.textContent = 'Средний';
                    qualityElement.className = 'badge bg-warning';
                } else if (productsCount <= 50) {
                    reliabilityElement.textContent = 'Высокий';
                    reliabilityElement.className = 'text-primary';
                    qualityElement.textContent = 'Хороший';
                    qualityElement.className = 'badge bg-info';
                } else {
                    reliabilityElement.textContent = 'Очень высокий';
                    reliabilityElement.className = 'text-success';
                    qualityElement.textContent = 'Отличный';
                    qualityElement.className = 'badge bg-success';
                }
                
                // Расчет срока сотрудничества (примерный на основе количества товаров)
                const cooperationElement = document.getElementById('modalSupplierCooperation');
                if (productsCount === 0) {
                    cooperationElement.textContent = 'Новый поставщик';
                } else if (productsCount <= 10) {
                    cooperationElement.textContent = '1-3 месяца';
                } else if (productsCount <= 50) {
                    cooperationElement.textContent = '3-12 месяцев';
                } else {
                    cooperationElement.textContent = 'Более года';
                }
                
                // Расчет времени доставки
                const deliveryElement = document.getElementById('modalSupplierDelivery');
                if (productsCount === 0) {
                    deliveryElement.textContent = 'Неизвестно';
                } else if (productsCount <= 10) {
                    deliveryElement.textContent = '3-5 дней';
                } else if (productsCount <= 50) {
                    deliveryElement.textContent = '2-3 дня';
                } else {
                    deliveryElement.textContent = '1-2 дня';
                }
                
                // Ссылки на редактирование и удаление
                document.getElementById('modalSupplierEditBtn').href = `index.php?controller=supplier&action=edit&id=${supplierId}`;
                document.getElementById('modalSupplierDeleteBtn').href = `index.php?controller=supplier&action=delete&id=${supplierId}`;
                
                // Показываем модальное окно
                const modal = new bootstrap.Modal(document.getElementById('supplierModal'));
                modal.show();
            });
        });
        
        // Очистка данных модального окна при закрытии
        document.getElementById('supplierModal').addEventListener('hidden.bs.modal', function () {
            // Сбрасываем все поля
            document.getElementById('modalSupplierName').textContent = '';
            document.getElementById('modalSupplierCompany').textContent = '';
            document.getElementById('modalSupplierId').textContent = '';
            document.getElementById('modalSupplierContact').textContent = '';
            document.getElementById('modalSupplierPhone').textContent = '';
            document.getElementById('modalSupplierEmail').textContent = '';
            document.getElementById('modalSupplierAddress').textContent = '';
            document.getElementById('modalSupplierProductCount').textContent = '0';
            document.getElementById('modalSupplierStatus').textContent = '';
            document.getElementById('modalSupplierStatus').className = 'badge';
            document.getElementById('modalSupplierProgressBar').style.width = '0%';
            document.getElementById('modalSupplierProgressBar').className = 'progress-bar';
            document.getElementById('modalSupplierProgressBar').textContent = '';
            document.getElementById('modalSupplierMessage').textContent = '';
            document.getElementById('modalSupplierAlert').className = 'alert';
            document.getElementById('modalSupplierRating').textContent = '';
            document.getElementById('modalSupplierRating').className = '';
            document.getElementById('modalSupplierRecommendation').textContent = '';
            document.getElementById('modalSupplierReliability').textContent = '';
            document.getElementById('modalSupplierReliability').className = '';
            document.getElementById('modalSupplierQuality').textContent = '';
            document.getElementById('modalSupplierQuality').className = 'badge';
            document.getElementById('modalSupplierCooperation').textContent = 'Не указано';
            document.getElementById('modalSupplierDelivery').textContent = 'Не указано';
        });
    </script>
</body>
</html>