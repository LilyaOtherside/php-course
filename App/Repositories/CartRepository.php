<?php

namespace App\Repositories;

use App\Models\Product;
use App\Services\Cart\Contracts\CartContract;

class CartRepository
{
    public function payload(CartContract $service): array
    {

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
            $products = Product::where('id', 'IN',  $productIds)->get();

            foreach ($cartData as $productId => $quantity) {
                /**
                 * @var Product $product
                 */
                $product = array_find($products, fn (Product $pr) => $pr->id === $productId);

                $subTotal += round($product->price * $quantity, 2);
                $discount += $product->getDiscount();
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
}
