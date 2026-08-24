<?php

return new class implements \App\Commands\Migrations\Contracts\Migration {
    public function up(): string
    {
        return '
        CREATE TABLE IF NOT EXISTS orders (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            user_id INT(10) UNSIGNED,
            cancelled BOOL NOT NULL DEFAULT 0,
            sub_total FLOAT DEFAULT 0 NOT NULL,
            discount FLOAT DEFAULT 0 NOT NULL,
            total FLOAT DEFAULT 0 NOT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
        );
        ';
    }

    public function down(): string
    {
        return 'DROP TABLE IF EXISTS orders';
    }
};