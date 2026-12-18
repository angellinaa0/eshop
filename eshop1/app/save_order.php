<?php
try { $items=Basket::get(); unset($items['order-id']); if (!$items) throw new RuntimeException('Корзина пуста.');
$order=new Order(Cleaner::str($_POST['customer']??''),Cleaner::str($_POST['email']??''),Cleaner::str($_POST['phone']??''),Cleaner::str($_POST['address']??''),Basket::get()['order-id']??bin2hex(random_bytes(8)),'',$items);
if (!$order->customer || !filter_var($order->email,FILTER_VALIDATE_EMAIL) || !$order->phone || !$order->address) throw new RuntimeException('Заполните все поля корректно.');
Eshop::saveOrder($order); echo '<h2>Заказ успешно оформлен!</h2><p><a href="' . htmlspecialchars(app_url('catalog'), ENT_QUOTES, 'UTF-8') . '">Вернуться в каталог</a></p>';
} catch(Throwable $e) { echo '<p>' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p><p><a href="' . htmlspecialchars(app_url('basket'), ENT_QUOTES, 'UTF-8') . '">Вернуться в корзину</a></p>'; }
