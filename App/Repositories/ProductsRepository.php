<?php

namespace App\Repositories;

use App\Models\Ingredient;
use App\Models\Product;
use App\Models\Recipe;

class ProductsRepository
{
    public function extendedQuery(?string $category = null, bool $available = true, bool $additional = false): Product
    {
        $query = Product::select('products.*')
            ->with('category')
            ->where('additional', 'IS', $additional);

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
}
