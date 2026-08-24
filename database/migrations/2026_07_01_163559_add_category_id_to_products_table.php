<?php

return new class implements \App\Commands\Migrations\Contracts\Migration {
    public function up(): string
    {
        return '
        ALTER TABLE products ADD COLUMN category_id SMALLINT UNSIGNED AFTER id;
        ALTER TABLE products ADD CONSTRAINT categories_id_fk FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL; 
        ';
    }

    public function down(): string
    {
        return '
        ALTER TABLE products DROP CONSTRAINT categories_id_fk;
        ALTER TABLE products DROP COLUMN category_id;
        ';
    }
};