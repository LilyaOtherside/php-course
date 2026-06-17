<?php

return new class implements \App\Commands\Migrations\Contracts\Migration {
    public function up(): string
    {
        return '
        CREATE TABLE IF NOT EXISTS categories (
            id SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL UNIQUE,
            slug VARCHAR(255) NOT NULL UNIQUE,
            parent_id SMALLINT UNSIGNED,
            
            FOREIGN KEY (parent_id) REFERENCES categories (id) ON DELETE SET NULL
        );
        ';
    }

    public function down(): string
    {
        return 'DROP TABLE IF EXISTS categories';
    }
};