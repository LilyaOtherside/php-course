<?php
require BASE_DIR . '/vendor/autoload.php';

const STORAGE_DIR = BASE_DIR . '/public/storage';

use Dotenv\Dotenv;
 

$dotenvFile = !empty($_ENV['APP_ENV']) && $_ENV['APP_ENV'] === 'testing' ? '.env.testing' : '.env';

Dotenv::createUnsafeImmutable(BASE_DIR, $dotenvFile)->load();

container();

foreach (require BASE_DIR . '/configs/observers.php' ?? [] as $model => $observers) {
    foreach ($observers as $observer) {
        call_user_func_array([$model, 'observe'], [$observer]);
    }
}
