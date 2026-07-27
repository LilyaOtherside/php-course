<?php

namespace Database\seeders\Content;

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Product;
use App\Models\Recipe;
use App\Services\FileService;
use PDO;

class ProductsSeeder extends Base
{

    public function __construct(protected FileService $fileService, protected array $data = [])
    {
        parent::__construct($this->data);
    }

    public function run(): void
    {
        $categories = Category::all();
        $ingredients = Ingredient::all();

        foreach($this->data as $productData) {
            $slug = slug($productData['name']);

            if (!Product::where('slug','=', $slug)->exists()) {
                $categorySlug = slug($productData['category']);
                $category = array_find($categories, fn($cat) => $cat->slug === $categorySlug);

                $thumbnailData = [
                    'tmp_name' => BASE_DIR . '/public/assets/to-upload/' . $productData['thumbnail'],
                    'name' => $productData['thumbnail'],
                ];

                $thumbnail = $this->fileService->save($thumbnailData, "products/$slug", true);
                $product = Product::createAndReturn([
                    'slug' => $slug,
                    'name' => $productData['name'],
                    'description' => $productData['description'],
                    'price' => $productData['price'],
                    'category_id' => $category ? $category->id : null,
                    'discount' => rand(0, 30),
                    'is_active' => true,
                    'additional' => !empty($productData['additional']) ? 1 : 0,
                    'thumbnail' => $thumbnail,
                ]);

                if ($product) {
                    foreach ($productData['ingredients'] as $name => $amount) {
                        $ingredient = array_find($ingredients, fn($ing) => $ing->name === $name);

                        Recipe::create([
                            'product_id' => $product->id,
                            'ingredient_id' => $ingredient->id,
                            'amount' => $amount * 1000,
                        ]);
                    }
                }
            }
        }
    }
}
