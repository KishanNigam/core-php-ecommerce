<?php
session_start();

define('BASE_PATH', __DIR__);

require_once BASE_PATH . '/app/config/config.php';
require_once BASE_PATH . '/app/config/database.php';

// Basic route handling
$route = $_GET['url'] ?? 'home';

switch ($route) {
    case '':
    case 'home':
        require_once BASE_PATH . '/views/frontend/home.php';
        break;

    case 'product':
    require_once BASE_PATH . '/views/frontend/product-detail.php';
    break;
    
    default:
        http_response_code(404);
        echo "Page not found";
        break;
}
