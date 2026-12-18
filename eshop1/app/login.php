<?php
$user=new User(Cleaner::str($_POST['login']??''), (string)($_POST['password']??''));
if(Eshop::logIn($user)){header('Location: ' . app_url('admin'));exit;} echo '<p>Неверный логин или пароль.</p><p><a href="' . htmlspecialchars(app_url('enter'), ENT_QUOTES, 'UTF-8') . '">Повторить</a></p>';
