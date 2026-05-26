<?php

namespace App\Model;

use App\Entity\Product;

class CartItem
{
    public function __construct(
        private string $id,
        private Product $product,
        private float $price,
        private int $quantity,
    ) {
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getProduct(): Product
    {
        return $this->product;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function setQuantity(int $quantity): void
    {
        $this->quantity = $quantity;
    }

    public function getLineTotal(): float
    {
        return $this->price * $this->quantity;
    }
}
