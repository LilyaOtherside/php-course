<?php

return new class implements \App\Commands\Migrations\Contracts\Migration {
    public function up(): string
    {
        return 'ALTER TABLE users ADD COLUMN `phone` VARCHAR(255) NULL DEFAULT NULL';
    }

    public function down(): string
    {
        return 'ALTER TABLE users DROP COLUMN `phone`';
    }
};