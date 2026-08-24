<?php

return new class implements \App\Commands\Migrations\Contracts\Migration {
    public function up(): string
    {
        return '
        CREATE TABLE IF NOT EXISTS recipes (
            id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            product_id INT(11) UNSIGNED NOT NULL,
            ingredient_id INT(11) UNSIGNED NOT NULL,
            amount FLOAT DEFAULT 0,
            
            FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
            FOREIGN KEY (ingredient_id) REFERENCES ingredients(id) ON DELETE CASCADE
        );
        ';
    }

    public function down(): string
    {
        return 'DROP TABLE IF EXISTS recipes';
    }
};