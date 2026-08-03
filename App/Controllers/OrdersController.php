<?php

namespace App\Controllers;

use App\Repositories\CartRepository;
use App\Repositories\OrdersRepository;
use App\Services\Cart\Contracts\CartContract;
use Core\Controller;
use Core\Request;

class OrdersController extends Controller
{
    public function __construct(
        protected OrdersRepository $repository,
        protected CartContract $cart,
        protected CartRepository $cartRepository,
    )
    {
    }

    public function index(Request $request)
    {

    }

    public function show(Request $request)
    {

    }

    public function store(Request $request)
    {
        $order = $this->repository->store();

        if (!$order) {
            return $this->responseApi(422, [
                'message' => $this->repository->getError(),
                'cart' => $this->cartRepository->payload($this->cart)
            ]);
        }

        return $this->responseApi(201, [
            'message' => 'An order has been created.',
            'orderId' => $order->id,
            'cart' => $this->cartRepository->payload($this->cart)
        ]);
    }
}
