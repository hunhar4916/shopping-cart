<?php
// Front controller: routes every request to the right controller (MVC)
session_start();
date_default_timezone_set('America/New_York');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/helpers.php';
require_once __DIR__ . '/../controllers/CatalogController.php';
require_once __DIR__ . '/../controllers/CartController.php';

$page     = $_GET['page'] ?? 'catalog';
$isPost   = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';

try {
    switch ($page) {
        case 'cart':
            (new CartController())->index();
            break;
        case 'checkout':
            $isPost ? (new CartController())->checkout() : redirect('cart');
            break;
        case 'catalog':
        default:
            $isPost ? (new CatalogController())->handle() : (new CatalogController())->index();
            break;
    }
} catch (PDOException $ex) {
    http_response_code(500);
    echo '<h2>Database error</h2><p>Check that MySQL is running and the settings in config/database.php are correct.</p>';
}