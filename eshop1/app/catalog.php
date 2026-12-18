<?php $items=Eshop::getItemsFromCatalog(); ?>
<h1>Каталог товаров</h1><p class="admin"><a href="<?= app_url('admin') ?>">админка</a></p><p>Товаров в <a href="<?= app_url('basket') ?>">корзине</a>: <?= Basket::count() ?></p>
<table><tr><th>Название</th><th>Автор</th><th>Год издания</th><th>Цена, руб.</th><th>В корзину</th></tr>
<?php foreach($items as $book): ?><tr><td><?= htmlspecialchars($book->title) ?></td><td><?= htmlspecialchars($book->author) ?></td><td><?= $book->pubyear ?></td><td><?= number_format($book->price,2,',',' ') ?></td><td><a href="<?= app_url('add_item_to_basket') ?>?id=<?= $book->id ?>">Добавить</a></td></tr><?php endforeach; ?></table>
