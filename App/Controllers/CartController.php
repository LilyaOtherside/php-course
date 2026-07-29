<?php

namespace App\Controllers;

use App\Models\Product;
use App\Repositories\CartRepository;
use App\Services\Cart\Contracts\CartContract;
use Core\Controller;
use Core\Request;

class CartController extends Controller
{
    public function __construct(protected CartContract $cart, protected CartRepository $repository)
    {
    }

    public function index(Request $request)
    {
        dd($this->repository->prepareCart($this->cart));
    }

    public function add(Request $request)
    {
        $productId = $request->has('product_id') ? (int)$request->get('product_id') : null;
        $quantity = (int)$request->get('quantity', 1);

        if (!$productId) {
            return $this->responseApi(422, [
                'message' => 'Product id is required'
            ]);
        }

        if (!Product::isAvailable($productId, $this->cart->getQty($productId) + $quantity)) {
            return $this->responseApi(422, [
                'message' => "Product is unavailable with quantity " . ($this->cart->getQty($productId) + $quantity)
            ]);
        }

        if (!$this->cart->add($productId, $quantity)) {
            return $this->responseApi(422, [
                'message' => "Can't add product to your cart"
            ]);
        }

        return $this->responseApi(200, [
            'message' => 'Product added to cart'
        ]);
    }

}
