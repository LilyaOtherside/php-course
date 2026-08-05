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
        return $this->responseApi(
            200,
            [
                'cart' => $this->repository->payload($this->cart)
            ]
        );
    }

    public function update(Request $request)
    {
        $productId = $request->has('product_id') ? (int)$request->get('product_id') : null;
        $quantity = (int)$request->get('quantity', 1);

        if (!$productId) {
            return $this->responseApi(422, [
                'message' => 'Product id is required',
                'cart' => $this->repository->payload($this->cart)
            ]);
        }

        if (!$this->repository->hasEnoughIngredients($this->cart, $productId, $quantity)) {
            $message = "Product is unavailable with quantity " . $quantity
                . ' Ingredient(s) out of stock: ' . $this->repository->getErrors();

            return $this->responseApi(422, [
                'message' => $message,
                'cart' => $this->repository->payload($this->cart)
            ]);
        }

        if (!$this->cart->update($productId, $quantity)) {
            return $this->responseApi(422, [
                'message' => "Can't update quantity",
                'cart' => $this->repository->payload($this->cart)
            ]);
        }

        return $this->responseApi(200, [
            'message' => 'Product count updated',
            'cart' => $this->repository->payload($this->cart)
        ]);
    }

    public function add(Request $request)
    {
        $productId = $request->has('product_id') ? (int)$request->get('product_id') : null;
        $quantity = (int)$request->get('quantity', 1);

        if (!$productId) {
            return $this->responseApi(422, [
                'message' => 'Product id is required',
                'cart' => $this->repository->payload($this->cart)
            ]);
        }

        if (!$this->repository->hasEnoughIngredients($this->cart, $productId, $this->cart->getQty($productId) + $quantity)) {

            $message = "Product is unavailable with quantity " . ($this->cart->getQty($productId) + $quantity)
                . ' Ingredient(s) out of stock: ' . $this->repository->getErrors();

            return $this->responseApi(422, [
                'message' => $message,
                'cart' => $this->repository->payload($this->cart)
            ]);
        }

        if (!$this->cart->add($productId, $quantity)) {
            return $this->responseApi(422, [
                'message' => "Can't add product to your cart",
                'cart' => $this->repository->payload($this->cart)
            ]);
        }

        return $this->responseApi(200, [
            'message' => 'Product added to cart',
            'cart' => $this->repository->payload($this->cart)
        ]);
    }

    public function remove(Request $request)
    {
        $productId = $request->has('product_id') ? (int)$request->get('product_id') : null;

        if (!$productId) {
            return $this->responseApi(422, [
                'message' => 'Product id is required',
                'cart' => $this->repository->payload($this->cart)
            ]);
        }

        if (!$this->cart->remove($productId)) {
            return $this->responseApi(422, [
                'message' => "Can't remove product from cart",
                'cart' => $this->repository->payload($this->cart)
            ]);
        }

        return $this->responseApi(200, [
            'message' => 'Product removed from cart',
            'cart' => $this->repository->payload($this->cart)
        ]);
    }
}
