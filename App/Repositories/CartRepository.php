<?php

namespace App\Repositories;

use App\Models\Ingredient;
use App\Models\Product;
use App\Models\Recipe;
use App\Services\Cart\Contracts\CartContract;
use Core\View;

class CartRepository
{
    public function payload(CartContract $service): array
    {
        [$cart, $subTotal, $discount, $total] = $this->prepareCart($service);

        return [
            'count' => (int)array_sum(array_column($cart, 'quantity')),
            'itemsHtml' => View::renderToString('cart/parts/items', compact('cart')),
            'summaryHtml' => View::renderToString(
                'cart/parts/summary',
                compact('subTotal', 'discount', 'total')
            ),
        ];
    }

    public function prepareCart(CartContract $service): array
    {
        $cart = [];
        $subTotal = 0;
        $total = 0;
        $discount = 0;
        $cartData = $service->all();

        if (!empty($cartData)) {
            $productIds = array_keys($cartData);
            $products = Product::where('id', 'IN', $productIds)->get();

            foreach ($cartData as $productId => $quantity) {
                /**
                 * @var Product $product
                 */
                $product = array_find($products, fn(Product $pr) => $pr->id === $productId);

                $subTotal += round($product->price * $quantity, 2);
                $discount += round($product->getDiscount() * $quantity, 2);
                $total += round($product->getPrice() * $quantity, 2);

                $cart[] = [
                    'quantity' => $quantity,
                    'product' => [
                        ...$product->toArray(),
                        'price' => $product->getPrice()
                    ],
                ];
            }
        }

        return [$cart, $subTotal, $discount, $total];
    }

    public function isAvailableIngredients(CartContract $service, int $productId, int $quantity): bool
    {
        $cartItems = $service->all();

        $cartItems[$productId] = $quantity;

        $recipes = Recipe::where('product_id', 'IN', array_keys($cartItems))->get();
        $ingredients = Ingredient::where(
            'id',
            'IN',
            array_map(fn(Recipe $recipe) => $recipe->ingredient_id, $recipes),
        )->get();

        foreach ($cartItems as $productId => $quantity) {
            $productRecipes = array_find($recipes, fn(Recipe $recipe) => $recipe->product_id === $productId);
            $ingredientsAmount = [];
            foreach ($productRecipes as $recipe) {
                $ingredientsAmount[$recipe->ingredient_id] = $recipe->amount;
            }

            for($i = 0; $i < count($ingredients); $i++) {
                if (in_array($ingredients[$i]->id, array_keys($ingredientsAmount))) {
                    $ingredients[$i]->amount -= $ingredientsAmount[$ingredients[$i]->id];

                    if ($ingredients[$i]->amount < 0) {
                        return false;
                    }
                }
            }
        }

        return true;
    }
}
