<?php

namespace App\Models;

use Core\Attributes\Relation;
use Core\Model;

#[Relation('category', Category::class, 'category_id', 'id', false)]
#[Relation('recipes', Recipe::class, 'id', 'product_id', true)]
class Product extends Model
{
    static public function getTableName(): string
    {
        return 'products';
    }

    static public function isAvailable(int $productId, int $quantity): bool
    {
        $recipesIds = Recipe::select('id')
            ->where('product_id', '=', $productId)
            ->pluck('id');


        $availableItems = Recipe::select('recipes.id')
            ->rightJoin(
                'ingredients',
                'recipes.ingredient_id = ingredients.id',
                'AND',
                "ingredients.amount >= (recipes.amount * $quantity)"
            )
            ->where('recipes.product_id', '=', $productId)
            ->pluck('id');

        return $recipesIds === $availableItems;
    }

    public function getDiscount(): float
    {
        return round(
            $this->attributes['price'] * $this->attributes['discount'] / 100,
            2
        );
    }

    public function getPrice(): float
    {
        return round($this->attributes['price'] - $this->getDiscount(), 2);
    }
}
