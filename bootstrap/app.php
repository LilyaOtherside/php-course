<?php
require BASE_DIR . '/vendor/autoload.php';

const STORAGE_DIR = BASE_DIR . '/public/storage';

use Dotenv\Dotenv;
 

Dotenv::createUnsafeImmutable(BASE_DIR)->load();

container();

foreach (require BASE_DIR . '/configs/observers.php' ?? [] as $model => $observers) {
    foreach ($observers as $observer) {
        call_user_func_array([$model, 'observe'], [$observer]);
    }
}
