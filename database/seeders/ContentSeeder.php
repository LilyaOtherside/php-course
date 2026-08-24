<?php

namespace Database\seeders;

use Core\Seeders;
use Database\seeders\Content\CategoriesSeeder;
use Database\seeders\Content\IngredientsSeeder;
use Database\seeders\Content\ProductsSeeder;
use Throwable;

class ContentSeeder extends Seeders
{
    const string CONTENT_FILE = __DIR__ . '/data/content.php';

    protected array $products = [], $ingredients = [], $categories = [];

    public function run(): void
    {
        try {
            db()->beginTransaction();

            // prepare data
            $this->prepareContent();

            container()->make(CategoriesSeeder::class, ['data' => $this->categories])->run();
            container()->make(IngredientsSeeder::class, ['data' => $this->ingredients])->run();
            container()->make(ProductsSeeder::class, ['data' => $this->products])->run();

            db()->commit();
        } catch (Throwable $th) {
            db()->rollBack();

            dd($th->getMessage());
        }
    }

    protected function prepareContent(): void
    {
        $this->products = require static::CONTENT_FILE;

        $this->categories = $this->unique(
            array_column($this->products, 'category'),
        );

        $ingredients = array_map(fn ($product) => array_keys($product['ingredients']), $this->products);

        $this->ingredients = $this->unique(
            array_reduce(
                $ingredients,
                function (array $data, array $ingredients): array {
                    array_push($data, ...$ingredients);
                    return $data;
                },
                []
            )
        );
    }

    protected function unique(array $data): array
    {
        return array_values(
            array_unique($data)
        );
    }
}
