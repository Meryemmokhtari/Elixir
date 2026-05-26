<?php

namespace App\Service;

use App\Contract\CartInterface;
use App\Model\Cart;
use App\Model\CartItem;
use Symfony\Component\HttpFoundation\RequestStack;

class SessionCart implements CartInterface
{
    public function __construct(
        private readonly RequestStack $requestStack,
    ) {
    }

    public function add(CartItem $item, Cart $cart): Cart
    {
        $cart->addItem($item);
        $this->saveCart($cart);

        return $cart;
    }

    public function remove(CartItem $item, Cart $cart): Cart
    {
        $cart->removeItem($item);
        $this->saveCart($cart);

        return $cart;
    }

    public function getCart(string $identifier): Cart
    {
        $session = $this->requestStack->getSession();
        $key = $this->sessionKey($identifier);

        if ($session->has($key)) {
            $cart = $session->get($key);
            if ($cart instanceof Cart) {
                return $cart;
            }
        }

        $cart = new Cart($identifier, new \DateTime());
        $session->set($key, $cart);

        return $cart;
    }

    public function clearCart(string $identifier): void
    {
        $this->requestStack->getSession()->remove($this->sessionKey($identifier));
    }

    private function saveCart(Cart $cart): void
    {
        $this->requestStack->getSession()->set($this->sessionKey($cart->getId()), $cart);
    }

    private function sessionKey(string $identifier): string
    {
        return 'cart_'.$identifier;
    }
}
