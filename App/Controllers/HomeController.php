<?php

namespace App\Controllers;

use App\Models\Product;
use Core\Controller;
use Core\Request;

class HomeController extends Controller
{
    public function __invoke(Request $request)
    {
        $products = Product::with('category', 'recipes.ingredient')->get();
        return $this->response(
            'dashboard/index',
            compact('products')
        );
    }
}
