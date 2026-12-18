<?php $orders=Eshop::getOrders(); ?>
<h1>Поступившие заказы:</h1><a href="<?= app_url('admin') ?>">Назад в админку</a><hr>
<?php foreach($orders as $order): $items=Eshop::getOrderedItems($order['order_id']); $sum=0; ?>
<h2>Заказ номер: <?= htmlspecialchars($order['order_id']) ?></h2><p><b>Заказчик:</b> <?= htmlspecialchars($order['customer']) ?></p><p><b>Email:</b> <?= htmlspecialchars($order['email']) ?></p><p><b>Телефон:</b> <?= htmlspecialchars($order['phone']) ?></p><p><b>Адрес доставки:</b> <?= htmlspecialchars($order['address']) ?></p><p><b>Дата размещения заказа:</b> <?= htmlspecialchars($order['created']) ?></p>
<h3>Купленные товары:</h3><table><tr><th>N п/п</th><th>Название</th><th>Автор</th><th>Год издания</th><th>Цена, руб.</th><th>Количество</th></tr>
<?php foreach($items as $i=>$book): $sum+=$book['price']*$book['quantity']; ?><tr><td><?= $i+1 ?></td><td><?= htmlspecialchars($book['title']) ?></td><td><?= htmlspecialchars($book['author']) ?></td><td><?= $book['pubyear'] ?></td><td><?= $book['price'] ?></td><td><?= $book['quantity'] ?></td></tr><?php endforeach; ?></table><p>Всего товаров в заказе на сумму: <?= number_format($sum,2,',',' ') ?> руб.</p><hr>
<?php endforeach; ?>
