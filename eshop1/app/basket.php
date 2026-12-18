<?php $items=Eshop::getItemsFromBasket(); $total=0; ?>
<p>Вернуться в <a href="<?= app_url('catalog') ?>">каталог</a></p><h1>Ваша корзина</h1>
<table><tr><th>N п/п</th><th>Название</th><th>Автор</th><th>Год издания</th><th>Цена, руб.</th><th>Количество</th><th>Удалить</th></tr>
<?php foreach($items as $i=>$book): $sum=$book['price']*$book['quantity']; $total+=$sum; ?><tr><td><?= $i+1 ?></td><td><?= htmlspecialchars($book['title']) ?></td><td><?= htmlspecialchars($book['author']) ?></td><td><?= $book['pubyear'] ?></td><td><?= $book['price'] ?></td><td><?= $book['quantity'] ?></td><td><a href="<?= app_url('remove_item_from_basket') ?>?id=<?= $book['id'] ?>">Удалить</a></td></tr><?php endforeach; ?></table>
<p>Всего товаров в корзине на сумму: <?= number_format($total,2,',',' ') ?> руб.</p>
<?php if($items): ?><div style="text-align:center"><input type="button" value="Оформить заказ!" onclick="location.href='<?= app_url('create_order') ?>'"></div><?php else: ?><p>Корзина пуста.</p><?php endif; ?>
