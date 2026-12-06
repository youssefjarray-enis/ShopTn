<?php
// Contrôleur frontal (Front Controller) : index.php?r=controleur/action
require __DIR__ . '/app/bootstrap.php';

$routes = [
    'shop'             => 'ShopController',
    'auth'             => 'AuthController',
    'cart'             => 'CartController',
    'order'            => 'OrderController',
    'admin'            => 'AdminController',
    'admin-products'   => 'AdminProductController',
    'admin-categories' => 'AdminCategoryController',
    'admin-orders'     => 'AdminOrderController',
];
[$c, $a] = array_pad(explode('/', $_GET['r'] ?? 'shop/index', 2), 2, 'index');
$class = $routes[$c] ?? null;
$a = preg_replace('/[^a-z]/i', '', $a ?: 'index');

if ($class && method_exists($class, $a) && (new ReflectionMethod($class, $a))->isPublic()) {
    (new $class())->$a();
} else {
    http_response_code(404);
    (new ShopController())->notFound();
}
