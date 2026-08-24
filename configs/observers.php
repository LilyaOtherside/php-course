<?php

use App\Models\Product;
use App\Observers\Product\RemoveImageFileObserver;

return [
    Product::class => [
        RemoveImageFileObserver::class
    ]
];
