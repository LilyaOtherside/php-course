<?php

namespace App\Repositories;

use App\Models\Ingredient;
use App\Models\Product;
use App\Models\Recipe;
use App\Services\FileService;
use Core\Request;
use Exception;

class ProductsRepository
{
    public function extendedQuery(?string $category = null, ?bool $available = null, ?bool $additional = null): Product
    {
        $query = Product::select('products.*')
            ->with('category');

        if ($additional !== null) {
            $query->where('additional', 'IS', $additional);
        }

        if ($category) {
            $query->and('category_id', '=', $category);
        }

        if ($available) {
            $query = $query
                ->leftJoin(
                    Recipe::getTableName(),
                    'products.id', '=', 'recipes.product_id'
                )->leftJoin(
                    Ingredient::getTableName(),
                    'recipes.ingredient_id', '=', 'ingredients.id',
                    'AND',
                    'ingredients.amount', '>=', 'recipes.amount'
                )
                ->groupBy('products.id')
                ->having('COUNT(recipes.ingredient_id) = COUNT(ingredients.id)');
        }

        return $query;
    }

    public function create(Request $request): bool
    {
        try {
            $fields = $request->all();
            $slug = slug($fields['name']);
            $fields['slug'] = $slug;
            $fields['category_id'] = !empty($fields['category_id']) ? $fields['category_id'] : null;
            $fields['additional'] = !empty($fields['additional']) ? 1 : 0;
            $fields['is_active'] = !empty($fields['is_active']) ? 1 : 0;
            $ingredients = $this->getIngredients($fields);
            $fields['thumbnail'] = $this->uploadFile($slug, $request->files()['thumbnail']);

            db()->beginTransaction();
            // 1. create product
            if (!Product::create($fields)) {
                logger('Product was not created', ['fields' => $fields]);
                throw new Exception('Product not created');
            }
            $id = db()->lastInsertId();
            // 2. add ingredients to product
            $this->assignIngredients($id, $ingredients);
//            $thumbnail = $this->uploadFile($id, $request->files()['thumbnail']);
//            $product->update([
//                'thumbnail' => $thumbnail,
//            ]);
            // 3. update product with thumbnail column
            db()->commit();
            return true;
        } catch (Exception $e) {
            if (db()->inTransaction()) {
                db()->rollBack();
            }
            return false;
        }
    }

    private function assignIngredients(int $id, array $ingredients): void
    {
        foreach ($ingredients as $ingredient) {
            $result = Recipe::create([
                'product_id' => $id,
                'ingredient_id' => $ingredient['id'],
                'amount' => $ingredient['amount'],
            ]);

            if (!$result) {
                logger('Ingredient was not inserted', ['fields' => $ingredient]);
                throw new Exception('Ingredient not inserted');
            }
        }
    }

    private function uploadFile(string $id, array $file): string
    {
        if (empty($file) || $file['error'] !== 0) {
            logger('[ProductsRepository] Cannot upload file', [
                'id' => $id,
                'file' => $file,
            ]);
            throw new Exception('File Upload Failed');
        }
        return container()->make(FileService::class)->save($file, "products/$id");
    }

    private function getIngredients(array &$fields): array
    {
        $ingredients = [];

        if (!empty($fields['ingredients'])) {
            $ingredients = $fields['ingredients'];
            unset($fields['ingredients']);
        }

        return $ingredients;
    }
}
