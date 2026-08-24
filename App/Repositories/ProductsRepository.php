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
        $fields = $this->prepareFields($request);
        $ingredients = $this->getIngredients($fields);

        try {
            $fields['thumbnail'] = $this->uploadFile($fields['slug'], $request->files()['thumbnail']);
            db()->beginTransaction();
            if (!Product::create($fields)) {
                logger('Product was not created', ['fields' => $fields]);
                throw new Exception('Product not created');
            }
            $id = db()->lastInsertId();
            $this->assignIngredients($id, $ingredients);
            db()->commit();
            return true;
        } catch (Exception $e) {
            if (db()->inTransaction()) {
                db()->rollBack();
            }

            logger($e->getMessage(), compact('fields'));

            return false;
        }
    }

    public function update(Product $product, Request $request): bool
    {
        $fields = $this->prepareFields($request);
        $ingredients = $this->getIngredients($fields);

        try {
            $file = $request->files()['thumbnail'];
            if (!empty($file) && $file['error'] === UPLOAD_ERR_OK) {
                $fields['thumbnail'] = $this->uploadFile($fields['slug'], $request->files()['thumbnail']);
            }
            db()->beginTransaction();

            $product = $product->updateAndReturn($fields);

            $this->deleteProductIngredients($product->id);
            $this->assignIngredients($product->id, $ingredients);
            db()->commit();
            return true;
        } catch (Exception $e) {
            if (db()->inTransaction()) {
                db()->rollBack();
            }

            logger($e->getMessage(), compact('fields'));

            return false;
        }
    }

    public function delete(int $id): bool
    {
        try {
            db()->beginTransaction();

            $this->deleteProductIngredients($id);

            $product = Product::find($id);
            $product->destroy();

            db()->commit();

            return true;
        } catch (Exception $exception) {
            if (db()->inTransaction()) {
                db()->rollBack();
            }
            logger($exception->getMessage(), ['id' => $id]);
            return false;
        }
    }

    private function deleteProductIngredients(int $id): void
    {
        $query = db()->prepare("DELETE FROM recipes WHERE product_id = :id");
        $query->bindParam(':id', $id);
        $query->execute();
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

    private function prepareFields(Request $request): array
    {
        $fields = $request->all();
        $fields['slug'] = slug($fields['name']);
        $fields['category_id'] = !empty($fields['category_id']) ? $fields['category_id'] : null;
        $fields['additional'] = !empty($fields['additional']) ? 1 : 0;
        $fields['is_active'] = !empty($fields['is_active']) ? 1 : 0;

        return $fields;
    }
}
