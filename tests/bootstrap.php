<?php

define('BASE_DIR', dirname(__DIR__));

require_once BASE_DIR . '/bootstrap/app.php';

if (empty($_ENV['APP_ENV']) || $_ENV['APP_ENV'] !== 'testing') {
    fwrite(STDERR, "Environment variable 'APP_ENV' is not set or not equal 'testing'.\n");
    exit(1);
}

$database = getenv('DB_DATABASE');
if (!str_ends_with($database, '_test')) {
    fwrite(STDERR, "Database name '{$database}' does not end with '_test'.\n");
    exit(1);
}

$_SESSION = [];
$_SERVER['HTTP_HOST'] ??= 'localhost';
$_SERVER['REQUEST_SCHEME'] ??= 'http';
$_SERVER['REQUEST_URI'] ??= '/';

\Core\DB::reset();

try {
    $query = db()->query("SELECT CONCAT('DROP TABLE IF EXISTS `', table_name, '`;')  FROM information_schema.tables WHERE table_schema = '$database';");
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_COLUMN);

    if (!empty($results)) {
        db()->exec('SET FOREIGN_KEY_CHECKS=0;');
        $script = implode("\n", $results);
        db()->exec($script);
    }

    exec('php cli.php migrations:run');
} catch (\Exception $e) {
    fwrite(STDERR, $e->getMessage());
    exit(1);
}
