<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Главная - Система управления магазином</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
</head>
<body>
    
    <div class="container mt-5">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <h1 class="display-4 mb-4">
                    <i class="bi bi-shop-window text-primary"></i> Добро пожаловать!
                </h1>
                <p class="lead mb-5">
                    Система управления магазином с полным циклом: от поставщиков до заказов клиентов
                </p>
                
                <div class="row g-4">
                    <div class="col-md-3">
                        <a href="index.php?controller=product&action=index" class="text-decoration-none">
                            <div class="card h-100 border-primary">
                                <div class="card-body text-center">
                                    <i class="bi bi-box display-1 text-primary mb-3"></i>
                                    <h5 class="card-title">Товары</h5>
                                    <p class="card-text text-muted">Управление товарами и остатками</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    
                    <div class="col-md-3">
                        <a href="index.php?controller=category&action=index" class="text-decoration-none">
                            <div class="card h-100 border-success">
                                <div class="card-body text-center">
                                    <i class="bi bi-tags display-1 text-success mb-3"></i>
                                    <h5 class="card-title">Категории</h5>
                                    <p class="card-text text-muted">Группировка товаров по категориям</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    
                    <div class="col-md-3">
                        <a href="index.php?controller=supplier&action=index" class="text-decoration-none">
                            <div class="card h-100 border-warning">
                                <div class="card-body text-center">
                                    <i class="bi bi-truck display-1 text-warning mb-3"></i>
                                    <h5 class="card-title">Поставщики</h5>
                                    <p class="card-text text-muted">Информация о поставщиках</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    
                    <div class="col-md-3">
                        <a href="index.php?controller=client&action=index" class="text-decoration-none">
                            <div class="card h-100 border-info">
                                <div class="card-body text-center">
                                    <i class="bi bi-people display-1 text-info mb-3"></i>
                                    <h5 class="card-title">Клиенты</h5>
                                    <p class="card-text text-muted">База данных клиентов</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
                
                <div class="row g-4 mt-2 justify-content-center">
                    <div class="col-md-6">
                        <a href="index.php?controller=order&action=index" class="text-decoration-none">
                            <div class="card h-100 border-danger">
                                <div class="card-body text-center">
                                    <i class="bi bi-cart display-1 text-danger mb-3"></i>
                                    <h5 class="card-title">Заказы</h5>
                                    <p class="card-text text-muted">Оформление и отслеживание заказов</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>