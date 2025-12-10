<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Клиенты</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <style>
        .client-card {
            transition: all 0.3s;
        }
        .client-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .status-active {
            color: #198754;
        }
        .status-inactive {
            color: #dc3545;
        }
    </style>
</head>
<body>
    
    <div class="container-fluid mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1><i class="bi bi-people"></i> Клиенты</h1>
                <p class="text-muted">Управление базой клиентов</p>
            </div>
            <div>
                <a href="index.php?controller=client&action=create" class="btn btn-primary">
                    <i class="bi bi-person-plus"></i> Добавить клиента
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
                    <input type="hidden" name="controller" value="client">
                    <input type="hidden" name="action" value="index">
                    
                    <div class="col-md-3">
                        <label class="form-label">Поиск</label>
                        <input type="text" class="form-control" name="search" 
                               value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                               placeholder="Имя, фамилия, email...">
                    </div>
                    
                    <div class="col-md-2">
                        <label class="form-label">Дата регистрации от</label>
                        <input type="date" class="form-control" name="date_from" 
                               value="<?= htmlspecialchars($_GET['date_from'] ?? '') ?>">
                    </div>
                    
                    <div class="col-md-2">
                        <label class="form-label">Дата регистрации до</label>
                        <input type="date" class="form-control" name="date_to" 
                               value="<?= htmlspecialchars($_GET['date_to'] ?? '') ?>">
                    </div>
                    
                    <div class="col-md-3">
                        <label class="form-label">Сортировка</label>
                        <select class="form-select" name="sort">
                            <option value="">По умолчанию</option>
                            <option value="name_asc" <?= ($_GET['sort'] ?? '') == 'name_asc' ? 'selected' : '' ?>>По имени (А-Я)</option>
                            <option value="name_desc" <?= ($_GET['sort'] ?? '') == 'name_desc' ? 'selected' : '' ?>>По имени (Я-А)</option>
                            <option value="date_asc" <?= ($_GET['sort'] ?? '') == 'date_asc' ? 'selected' : '' ?>>По дате (старые)</option>
                            <option value="date_desc" <?= ($_GET['sort'] ?? '') == 'date_desc' ? 'selected' : '' ?>>По дате (новые)</option>
                            <option value="orders_asc" <?= ($_GET['sort'] ?? '') == 'orders_asc' ? 'selected' : '' ?>>По заказам (меньше)</option>
                            <option value="orders_desc" <?= ($_GET['sort'] ?? '') == 'orders_desc' ? 'selected' : '' ?>>По заказам (больше)</option>
                        </select>
                    </div>
                    
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-funnel"></i> Фильтровать
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Таблица клиентов -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Список клиентов</h5>
                <span class="badge bg-primary">
                    Всего: <?= count($clients) ?>
                </span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Клиент</th>
                                <th>Контакты</th>
                                <th>Регистрация</th>
                                <th>Заказы</th>
                                <th>Статус</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($clients)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="bi bi-people display-4"></i><br>
                                            Клиенты не найдены
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($clients as $client): ?>
                                <tr class="client-card">
                                    <td class="fw-bold">#<?= $client['id'] ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($client['last_name']) ?> <?= htmlspecialchars($client['first_name']) ?></strong><br>
                                        <small class="text-muted">ID: <?= $client['id'] ?></small>
                                    </td>
                                    <td>
                                        <?php if ($client['email']): ?>
                                            <i class="bi bi-envelope"></i> <?= htmlspecialchars($client['email']) ?><br>
                                        <?php endif; ?>
                                        <?php if ($client['phone']): ?>
                                            <i class="bi bi-telephone"></i> <?= htmlspecialchars($client['phone']) ?>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?= date('d.m.Y', strtotime($client['registration_date'])) ?><br>
                                        <small class="text-muted"><?= $client['registration_date'] ?></small>
                                    </td>
                                    <td>
                                        <span class="badge bg-info rounded-pill">
                                            <?= $client['order_count'] ?? 0 ?>
                                        </span> заказов<br>
                                        <?php if ($client['total_spent'] ?? 0 > 0): ?>
                                            <small class="text-success">
                                                <?= number_format($client['total_spent'] ?? 0, 2) ?> руб.
                                            </small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($client['order_count'] ?? 0 > 0): ?>
                                            <span class="badge bg-success">Активный</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Новый</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="index.php?controller=client&action=show&id=<?= $client['id'] ?>" 
                                               class="btn btn-outline-primary" title="Просмотр">
                                                <i class="bi bi-eye"></i> Подробнее
                                            </a>
                                            <a href="index.php?controller=client&action=edit&id=<?= $client['id'] ?>" 
                                               class="btn btn-outline-warning" title="Редактировать">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="index.php?controller=client&action=delete&id=<?= $client['id'] ?>" 
                                               class="btn btn-outline-danger" title="Удалить"
                                               onclick="return confirm('Удалить клиента?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">
                <div class="row">
                    <div class="col-md-6">
                        <small class="text-muted">
                            Показано <?= count($clients) ?> клиентов
                        </small>
                    </div>
                    <div class="col-md-6 text-end">
                    </div>
                </div>
            </div>
        </div>

        <!-- Статистика -->
        <div class="row mt-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Всего клиентов</h6>
                                <h2><?= count($clients) ?></h2>
                            </div>
                            <div class="display-4">
                                <i class="bi bi-people"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Активных клиентов</h6>
                                <h2>
                                    <?php
                                    $activeClients = array_filter($clients, function($client) {
                                        return ($client['order_count'] ?? 0) > 0;
                                    });
                                    echo count($activeClients);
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
            
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Новых сегодня</h6>
                                <h2>
                                    <?php
                                    $today = date('Y-m-d');
                                    $newToday = array_filter($clients, function($client) use ($today) {
                                        return $client['registration_date'] == $today;
                                    });
                                    echo count($newToday);
                                    ?>
                                </h2>
                            </div>
                            <div class="display-4">
                                <i class="bi bi-person-plus"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Общий доход</h6>
                                <h2>
                                    <?php
                                    $totalRevenue = array_sum(array_column($clients, 'total_spent'));
                                    echo number_format($totalRevenue, 2) ?> руб.
                                </h2>
                            </div>
                            <div class="display-4">
                                <i class="bi bi-cash-stack"></i>
                            </div>
                        </div>
                    </div>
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
    </script>
</body>
</html>