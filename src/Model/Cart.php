<?php

namespace App\Model;

class Cart
{
    /** @var CartItem[] */
    private array $cartItems = [];

    public function __construct(
        private string $id,
        private \DateTime $createdAt,
    ) {
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getCreatedAt(): \DateTime
    {
        return $this->createdAt;
    }

    public function addItem(CartItem $item): void
    {
        foreach ($this->cartItems as $existing) {
            if ($existing->getId() === $item->getId()) {
                $existing->setQuantity($existing->getQuantity() + $item->getQuantity());

                return;
            }
        }

        $this->cartItems[] = $item;
    }

    public function removeItem(CartItem $item): void
    {
        $this->cartItems = array_values(array_filter(
            $this->cartItems,
            static fn (CartItem $cartItem): bool => $cartItem->getId() !== $item->getId(),
        ));
    }

    /**
     * @return CartItem[]
     */
    public function getItems(): array
    {
        return $this->cartItems;
    }

    public function getItemCount(): int
    {
        return array_sum(array_map(
            static fn (CartItem $item): int => $item->getQuantity(),
            $this->cartItems,
        ));
    }

    public function total(): float
    {
        return array_sum(array_map(
            static fn (CartItem $item): float => $item->getLineTotal(),
            $this->cartItems,
        ));
    }
}
