<?php

namespace App\Services\Cart;

use App\Services\Cart\Contracts\CartContract;
use Core\Auth\Auth;
use Exception;

class CartService implements CartContract
{

    public function all(): array
    {
        return $_SESSION['cart'] ?? [];
    }

    public function add(int $productId, int $quantity = 1): bool
    {
        try {
            $_SESSION['cart'][$productId] = !empty($_SESSION['cart'][$productId])
                ? $_SESSION['cart'][$productId] + $quantity
                : $quantity;

            return true;
        } catch (Exception $e) {
            logger('[CartService::add] ' . $e->getMessage(), [
                'userId' => Auth::getInstance()->get('id'),
                'productId' => $productId,
                'quantity' => $quantity,
            ]);
            return false;
        }
    }

    public function update(int $productId, int $quantity): bool
    {
        try {
            $_SESSION['cart'][$productId] = $quantity;

            return true;
        } catch (Exception $e) {
            logger('[CartService::update] ' . $e->getMessage(), [
                'userId' => Auth::getInstance()->get('id'),
                'productId' => $productId,
                'quantity' => $quantity,
            ]);
            return false;
        }
    }

    public function remove(int $productId): bool
    {
        try {
            unset($_SESSION['cart'][$productId]);
            return true;
        } catch (Exception $e) {
            logger('[CartService::add] ' . $e->getMessage(), [
                'userId' => Auth::getInstance()->get('id'),
                'productId' => $productId,
                'quantity' => $quantity,
            ]);
            return false;
        }
    }

    public function getQty(int $productId): int
    {
        return $_SESSION['cart'][$productId] ?? 0;
    }

    public function reset(): void
    {
        unset($_SESSION['cart']);
    }

    static public function count(): int
    {
        return array_sum($_SESSION['cart'] ?? []);
    }
}
