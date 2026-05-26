<?php

namespace App\Service;

use App\Contract\CartInterface;
use App\Model\Cart;
use App\Model\CartItem;

class ApiCart implements CartInterface
{
    public function add(CartItem $item, Cart $cart): Cart
    {
        dd('ApiCart::add called');
    }

    public function remove(CartItem $item, Cart $cart): Cart
    {
        dd('ApiCart::remove called');
    }

    public function getCart(string $identifier): Cart
    {
        dd('ApiCart::getCart called');
    }

    public function clearCart(string $identifier): void
    {
        dd('ApiCart::clearCart called');
    }
}
