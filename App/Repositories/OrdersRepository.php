<?php

namespace App\Repositories;

use App\Exceptions\OrderException;
use App\Models\Ingredient;
use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\Recipe;
use App\Services\Cart\Contracts\CartContract;

class OrdersRepository
{
    protected ?string $error = null;

    public function __construct(
        protected CartContract $cart,
        protected CartRepository $cartRepository
    )
    {
    }

    public function store(): ?Order
    {
        $this->error = null;

        [$cart, $subTotal, $discount, $total] = $this->cartRepository->prepareCart($this->cart);

        try {
            if (empty($cart)) {
                throw new OrderException('Cart is empty');
            }

            if (!$this->cartRepository->isValidCart($this->cart->all())) {
                $this->error = 'Ingredient(s) out of stock: ' . $this->cartRepository->getErrors();
                return null;
            }

            db()->beginTransaction();

            $order = Order::createAndReturn([
                'user_id' => auth()->get('id'),
                'total' => $total,
                'discount' => $discount,
                'sub_total' => $subTotal,
            ]);

            // add products to order
            foreach ($cart as $item) {
                // TODO: make insert method that allows to create multiple records through the 1 SQL query
                OrderProduct::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product']['id'],
                    'quantity' => $item['quantity'],
                    'single_price' => $item['product']['price'],
                    'product_title' => $item['product']['name'],
                ]);
            }
            // update ingredients
            $this->updateIngredients($this->cart->all());

            db()->commit();

            $this->cart->reset();

            return $order;
        } catch (OrderException $exception) {
            if (db()->inTransaction()) {
                db()->rollBack();
            }

            $this->error = $exception->getMessage();

            logger(
                $exception->getMessage(),
                [
                    'exception' => [
                        'file' => $exception->getFile(),
                        'line' => $exception->getLine(),
                        'trace' => $exception->getTrace(),
                        'message' => $exception->getMessage(),
                    ],
                    'cart' => $cart,
                    'user_id' => auth()?->get('id')
                ]
            );

            return null;
        }
    }

    public function getError(): string
    {
        return $this->error ?? '';
    }

    protected function updateIngredients(array $cartItems): void
    {
        $recipes = Recipe::where('product_id', 'IN', array_keys($cartItems))->get();
        $ingredients = array_map(fn(Recipe $recipe) => $recipe->ingredient_id, $recipes)
            |> array_unique(...)
            |> (fn ($ids) => Ingredient::where('id', 'IN', $ids)->get());

        foreach ($ingredients as $ingredient) {
            $totalAmount = array_filter($recipes, fn (Recipe $recipe) => $recipe->ingredient_id === $ingredient->id)
                |> (fn ($ingredientRecipes) => array_reduce(
                        $ingredientRecipes,
                        fn (int $sum, Recipe $recipe) => ($sum + $recipe->amount * $cartItems[$recipe->product_id]),
                        0
                    ));

            $ingredient->update([
                'amount' => $ingredient->amount - $totalAmount,
            ]);
        }
    }
}
