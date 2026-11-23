<?php
// Front controller: routes every request to the right controller (MVC)
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/CatalogController.php';
require_once __DIR__ . '/../controllers/CartController.php';

$page = $_GET['page'] ?? 'catalog';

switch ($page) {
    case 'cart':
        (new CartController())->index();
        break;
    case 'catalog':
    default:
        (new CatalogController())->index();
        break;
}