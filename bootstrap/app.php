<?php
require BASE_DIR . '/vendor/autoload.php';

const STORAGE_DIR = BASE_DIR . '/public/storage';

use Dotenv\Dotenv;
 

Dotenv::createUnsafeImmutable(BASE_DIR)->load();

container();
