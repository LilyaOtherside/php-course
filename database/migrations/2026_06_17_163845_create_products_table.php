<?php

return new class implements \App\Commands\Migrations\Contracts\Migration {
    public function up(): string
    {
        return '
        CREATE TABLE IF NOT EXISTS products (
            id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            is_active BOOL DEFAULT 0,
            additional BOOL DEFAULT 0,
            name VARCHAR(255) NOT NULL UNIQUE,
            description TEXT,
            price FLOAT NOT NULL DEFAULT 0,
            discount TINYINT UNSIGNED NOT NULL DEFAULT 0,
            thumbnail TEXT,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        );
        ';
    }

    public function down(): string
    {
        return 'DROP TABLE IF EXISTS products';
    }
};