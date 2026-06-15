<?php

return new class implements \App\Commands\Migrations\Contracts\Migration {
    public function up(): string
    {
        return '
        CREATE TABLE IF NOT EXISTS roles (
            id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL UNIQUE
        )
        ';
    }

    public function down(): string
    {
        return 'DROP TABLE IF EXISTS roles';
    }
};
