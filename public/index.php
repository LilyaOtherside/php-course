<?php

use App\Models\Product;
use Core\Router;

defined('BASE_DIR') || define('BASE_DIR', dirname(__DIR__)); // __DIR__ -> public dirname() -> nt-php-04-26

// Single EntryPoint
try {
    require_once BASE_DIR . '/bootstrap/app.php';

    $products = Product::where('category_id', 'IN', [3, 2])
        ->get();
    /**
     * SELECT *
     * FROM products
     * WHERE price > 3 AND category_id IN (3, 4)
     */
    dd($products);

    // register routes
    require_once BASE_DIR . '/routes/web.php';
    require_once BASE_DIR . '/routes/api.php';

    // dispatch
    Router::dispatch($_SERVER['REQUEST_URI']);
} catch (Throwable $e) {
    dd($e);
}
