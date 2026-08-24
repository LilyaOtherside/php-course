<?php

namespace App\Observers\Product;

use App\Models\Product;
use App\Services\FileService;

class RemoveImageFileObserver
{
    public function updated(Product $oldProduct, Product $newProduct): void
    {
        if ($oldProduct->thumbnail !== $newProduct->thumbnail) {
            container()->make(FileService::class)->delete($oldProduct->thumbnail);
        }
    }

    public function deleted(Product $product): void
    {
        container()->make(FileService::class)->delete($product->thumbnail);
    }
}
