<?php

namespace App\Repositories;

use App\Exceptions\OrderException;
use App\Models\Order;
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

            db()->beginTransaction();

            $order = Order::createAndReturn([
                'user_id' => auth()->get('id'),
                'total' => $total,
                'discount' => $discount,
                'sub_total' => $subTotal,
            ]);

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
}
