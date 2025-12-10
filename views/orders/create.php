<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Новый заказ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .product-select {
            cursor: pointer;
        }
        .product-select option {
            padding: 5px;
        }
        .item-row {
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 10px;
            background-color: #f8f9fa;
        }
        .remove-item {
            cursor: pointer;
        }
    </style>
</head>
<body>
    
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1><i class="bi bi-cart-plus"></i> Новый заказ</h1>
                <p class="text-muted">Создание нового заказа для клиента</p>
            </div>
            <a href="index.php?controller=order&action=index" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Назад
            </a>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php?controller=order&action=create" id="orderForm">
            <div class="row">
                <!-- Информация о клиенте -->
                <div class="col-md-4">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-person"></i> Информация о клиенте</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="client_id" class="form-label">Клиент *</label>
                                <select class="form-control" id="client_id" name="client_id" required>
                                    <option value="">Выберите клиента</option>
                                    <?php foreach ($clients as $client): ?>
                                        <option value="<?= $client['id'] ?>" 
                                                <?= ($_POST['client_id'] ?? '') == $client['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($client['last_name']) ?> <?= htmlspecialchars($client['first_name']) ?>
                                            <?php if ($client['email']): ?> - <?= htmlspecialchars($client['email']) ?><?php endif; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="status" class="form-label">Статус заказа *</label>
                                <select class="form-control" id="status" name="status" required>
                                    <option value="pending" <?= ($_POST['status'] ?? 'pending') == 'pending' ? 'selected' : '' ?>>Ожидание</option>
                                    <option value="processing" <?= ($_POST['status'] ?? '') == 'processing' ? 'selected' : '' ?>>В обработке</option>
                                    <option value="completed" <?= ($_POST['status'] ?? '') == 'completed' ? 'selected' : '' ?>>Завершен</option>
                                    <option value="cancelled" <?= ($_POST['status'] ?? '') == 'cancelled' ? 'selected' : '' ?>>Отменен</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Дата создания</label>
                                <input type="text" class="form-control" value="<?= date('d.m.Y H:i:s') ?>" readonly>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Товары в заказе -->
                <div class="col-md-8">
                    <div class="card mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><i class="bi bi-box"></i> Товары в заказе</h5>
                            <button type="button" id="addItem" class="btn btn-sm btn-primary">
                                <i class="bi bi-plus-circle"></i> Добавить товар
                            </button>
                        </div>
                        <div class="card-body">
                            <div id="itemsContainer">
                                <div class="item-row" id="itemTemplate">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label class="form-label">Товар *</label>
                                            <select class="form-control product-select" name="items[0][product_id]" required onchange="updateItemInfo(this)">
                                                <option value="">Выберите товар</option>
                                                <?php foreach ($products as $product): ?>
                                                    <option value="<?= $product['id'] ?>" 
                                                            data-price="<?= $product['price'] ?>"
                                                            data-stock="<?= $product['stock_quantity'] ?>"
                                                            data-name="<?= htmlspecialchars($product['name']) ?>">
                                                        <?= htmlspecialchars($product['name']) ?> 
                                                        (<?= $product['price'] ?> руб., остаток: <?= $product['stock_quantity'] ?>)
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Количество *</label>
                                            <input type="number" class="form-control quantity-input" 
                                                   name="items[0][quantity]" min="1" value="1" 
                                                   placeholder="Кол-во" required oninput="updateItemInfo(this)">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Цена</label>
                                            <input type="text" class="form-control price-display" readonly>
                                        </div>
                                        <div class="col-md-1 d-flex align-items-end">
                                            <button type="button" class="btn btn-danger remove-item" disabled>
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-md-12">
                                            <small class="text-muted item-info"></small>
                                            <input type="hidden" class="item-price" name="items[0][price]">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-4">
                                <div class="alert alert-info">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <strong>Товаров:</strong> <span id="totalItems">0</span> шт.
                                        </div>
                                        <div class="col-md-6 text-end">
                                            <h5>Итого: <span id="totalAmount">0.00</span> руб.</h5>
                                            <input type="hidden" id="total_amount" name="total_amount" value="0">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="bi bi-check-circle"></i> Создать заказ
                        </button>
                        <a href="index.php?controller=order&action=index" class="btn btn-secondary btn-lg">
                            <i class="bi bi-x-circle"></i> Отмена
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let itemCount = 1;
        
        $(document).ready(function() {
            // Добавить товар
            $('#addItem').click(function() {
                const newRow = $('#itemTemplate').clone();
                newRow.attr('id', 'item_' + itemCount);
                
                // Обновляем имена полей
                newRow.find('select, input').each(function() {
                    const name = $(this).attr('name');
                    if (name) {
                        $(this).attr('name', name.replace('[0]', '[' + itemCount + ']'));
                    }
                });
                
                // Очищаем значения
                newRow.find('select').val('');
                newRow.find('.quantity-input').val('1');
                newRow.find('.price-display').val('');
                newRow.find('.item-info').text('');
                newRow.find('.item-price').val('');
                newRow.find('.remove-item').prop('disabled', false);
                
                // Добавляем обработчики событий
                newRow.find('.product-select, .quantity-input').on('change input', function() {
                    updateItemInfo($(this));
                });
                
                $('#itemsContainer').append(newRow);
                itemCount++;
                calculateTotal();
                
                // Активируем кнопки удаления для всех, кроме первой
                $('.remove-item:not(:first)').prop('disabled', false);
            });
            
            // Удалить товар
            $(document).on('click', '.remove-item', function() {
                if ($('.item-row').length > 1) {
                    $(this).closest('.item-row').remove();
                    calculateTotal();
                    
                    // Если осталась одна строка, отключаем кнопку удаления
                    if ($('.item-row').length === 1) {
                        $('.remove-item').prop('disabled', true);
                    }
                }
            });
            
            // Инициализация
            calculateTotal();
        });
        
        function updateItemInfo(element) {
            const row = $(element).closest('.item-row');
            const select = row.find('.product-select');
            const quantityInput = row.find('.quantity-input');
            const priceDisplay = row.find('.price-display');
            const itemInfo = row.find('.item-info');
            const itemPrice = row.find('.item-price');
            
            const selectedOption = select.find('option:selected');
            const price = parseFloat(selectedOption.data('price')) || 0;
            const stock = parseInt(selectedOption.data('stock')) || 0;
            const quantity = parseInt(quantityInput.val()) || 0;
            const productName = selectedOption.data('name') || '';
            
            if (price > 0 && quantity > 0) {
                const total = price * quantity;
                priceDisplay.val(price.toFixed(2) + ' руб.');
                itemPrice.val(price);
                
                let infoText = `Цена: ${price.toFixed(2)} руб. × ${quantity} = ${total.toFixed(2)} руб.`;
                if (productName) {
                    infoText = `${productName} | ${infoText}`;
                }
                
                if (stock > 0) {
                    if (quantity > stock) {
                        infoText += ` ❌ Недостаточно на складе (остаток: ${stock})`;
                        itemInfo.removeClass('text-success').addClass('text-danger');
                        row.addClass('border-danger');
                    } else {
                        infoText += ` ✅ В наличии (остаток: ${stock})`;
                        itemInfo.removeClass('text-danger').addClass('text-success');
                        row.removeClass('border-danger');
                    }
                } else {
                    infoText += ' ❌ Нет в наличии';
                    itemInfo.removeClass('text-success').addClass('text-danger');
                    row.addClass('border-danger');
                }
                
                itemInfo.text(infoText);
            } else {
                priceDisplay.val('');
                itemPrice.val('');
                itemInfo.text('');
                row.removeClass('border-danger');
            }
            
            calculateTotal();
        }
        
        function calculateTotal() {
            let totalAmount = 0;
            let totalItems = 0;
            
            $('.item-row').each(function() {
                const select = $(this).find('.product-select');
                const quantityInput = $(this).find('.quantity-input');
                
                const selectedOption = select.find('option:selected');
                const price = parseFloat(selectedOption.data('price')) || 0;
                const quantity = parseInt(quantityInput.val()) || 0;
                
                totalAmount += price * quantity;
                if (price > 0 && quantity > 0) {
                    totalItems += quantity;
                }
            });
            
            $('#totalAmount').text(totalAmount.toFixed(2));
            $('#total_amount').val(totalAmount.toFixed(2));
            $('#totalItems').text(totalItems);
        }
        
        // Валидация формы
        $('#orderForm').submit(function(e) {
            let hasItems = false;
            let hasErrors = false;
            
            $('.product-select').each(function() {
                if ($(this).val()) {
                    hasItems = true;
                    
                    const row = $(this).closest('.item-row');
                    const quantityInput = row.find('.quantity-input');
                    const quantity = parseInt(quantityInput.val()) || 0;
                    const stock = parseInt($(this).find('option:selected').data('stock')) || 0;
                    
                    if (quantity > stock) {
                        hasErrors = true;
                        row.addClass('border-danger');
                        alert(`Количество товара "${$(this).find('option:selected').text()}" превышает остаток на складе (${stock} шт.)`);
                    }
                }
            });
            
            if (!hasItems) {
                e.preventDefault();
                alert('Добавьте хотя бы один товар в заказ!');
                return false;
            }
            
            if (hasErrors) {
                e.preventDefault();
                return false;
            }
            
            const clientId = $('#client_id').val();
            if (!clientId) {
                e.preventDefault();
                alert('Выберите клиента!');
                return false;
            }
            
            return confirm('Создать заказ на сумму ' + $('#totalAmount').text() + ' руб.?');
        });
    </script>
</body>
</html>