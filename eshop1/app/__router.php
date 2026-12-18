<?php
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if (BASE_URL !== '' && ($path === BASE_URL || str_starts_with($path, BASE_URL . '/'))) {
    $path = substr($path, strlen(BASE_URL));
}
$path = rtrim($path, '/') ?: '/';

$adminRoutes = ['/admin', '/admin/add_item_to_catalog', '/admin/save_item_to_catalog', '/admin/orders', '/admin/create_user', '/admin/save_user', '/admin/logout'];
if (in_array($path, $adminRoutes, true) && !Eshop::isAdmin()) {
    header('Location: ' . app_url('enter'));
    exit;
}

switch ($path) {
    case '/':
    case '/index.php': header('Location: ' . app_url('catalog')); exit;
    case '/catalog': require 'catalog.php'; break;
    case '/basket': require 'basket.php'; break;
    case '/admin': require ADMIN_DIR . 'admin.php'; break;
    case '/admin/add_item_to_catalog': require ADMIN_DIR . 'add_item_to_catalog.php'; break;
    case '/admin/save_item_to_catalog': require ADMIN_DIR . 'save_item_to_catalog.php'; break;
    case '/add_item_to_basket': require 'add_item_to_basket.php'; break;
    case '/remove_item_from_basket': require 'remove_item_from_basket.php'; break;
    case '/create_order': require 'create_order.php'; break;
    case '/save_order': require 'save_order.php'; break;
    case '/admin/orders': require ADMIN_DIR . 'orders.php'; break;
    case '/admin/create_user': require ADMIN_DIR . 'create_user.php'; break;
    case '/admin/save_user': require ADMIN_DIR . 'save_user.php'; break;
    case '/admin/logout': require ADMIN_DIR . 'logout.php'; break;
    case '/enter': require 'enter.php'; break;
    case '/login': require 'login.php'; break;
    default: require '404.php';
}
