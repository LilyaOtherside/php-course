<?php

return new class implements \App\Commands\Migrations\Contracts\Migration {
    public function up(): string
    {
        return '
        CREATE TABLE IF NOT EXISTS order_product (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            order_id BIGINT UNSIGNED NOT NULL,
            product_id INT(11) UNSIGNED,
            quantity TINYINT UNSIGNED NOT NULL,
            single_price FLOAT DEFAULT 0 NOT NULL,
            product_title VARCHAR(255) NOT NULL,

            FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE CASCADE,
            FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE SET NULL
        );
        ';
    }

    public function down(): string
    {
        return 'DROP TABLE IF EXISTS order_product';
    }
};