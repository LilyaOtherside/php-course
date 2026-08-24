<?php

namespace App\Services\Cart\Contracts;

interface CartContract
{
    public function all(): array;

    public function add(int $productId, int $quantity = 1): bool;

    public function update(int $productId, int $quantity): bool;

    public function remove(int $productId): bool;

    public function getQty(int $productId): int;

    public function reset(): void;
}
