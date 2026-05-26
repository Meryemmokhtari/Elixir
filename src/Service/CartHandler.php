<?php

namespace App\Service;

use App\Contract\CartInterface;
use App\Model\Cart;
use App\Model\CartItem;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class CartHandler
{
    public const IDENTIFIER = 'default';

    public function __construct(
        #[Autowire(service: SessionCart::class)]
        private readonly CartInterface $cart,
    ) {
    }

    public function add(CartItem $item): Cart
    {
        return $this->cart->add($item, $this->getCart());
    }

    public function remove(CartItem $item): Cart
    {
        return $this->cart->remove($item, $this->getCart());
    }

    public function getCart(): Cart
    {
        return $this->cart->getCart(self::IDENTIFIER);
    }

    public function clearCart(): void
    {
        $this->cart->clearCart(self::IDENTIFIER);
    }
}
