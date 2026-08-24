<?php

namespace App\Repositories;

use App\Models\Ingredient;
use App\Models\Product;
use App\Models\Recipe;
use App\Services\Cart\Contracts\CartContract;
use Core\View;

class CartRepository
{
    protected ?string $error = null;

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

    public function hasEnoughIngredients(CartContract $service, int $productId, int $quantity): bool
    {
        $cartItems = $service->all();
        $cartItems[$productId] = $quantity;

        return $this->isValidCart($cartItems);
    }

    public function isValidCart(array $cartItems): bool
    {
        $productIds = array_keys($cartItems);
        $cases = implode(' ', array_map(
            fn($id, $quantity) => "WHEN $id THEN $quantity",
            $productIds,
            $cartItems
        ));

        $result = Recipe::select('ingredients.name')
            ->join(
                Ingredient::getTableName(),
                'INNER',
                'recipes.ingredient_id',
                '=',
                'ingredients.id'
            )
            ->where('recipes.product_id', 'IN', $productIds)
            ->groupBy('ingredients.id', 'ingredients.amount')
            ->having("SUM(recipes.amount * CASE recipes.product_id $cases ELSE 0 END) > ingredients.amount")
            ->get(true);

        if (!empty($result)) {
            $ingredients = array_column($result, 'name');
            $this->error = implode(', ', $ingredients);
        }

        return empty($result);
    }

    public function getErrors(): string
    {
        $text = $this->error ?? '';
        $this->error = null;
        return $text;
    }
}
