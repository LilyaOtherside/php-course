<?php

return new class implements \App\Commands\Migrations\Contracts\Migration {
    public function up(): string
    {
        return 'ALTER TABLE products ADD COLUMN slug VARCHAR(255) UNIQUE AFTER name';
    }

    public function down(): string
    {
        return 'ALTER TABLE products DROP COLUMN slug';
    }
};