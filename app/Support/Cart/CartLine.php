<?php

namespace App\Support\Cart;

/**
 * One line of the demo bag: {productId, size, color, quantity}.
 */
final readonly class CartLine
{
    public function __construct(
        public string $productId,
        public string $size,
        public string $color,
        public int $quantity = 1,
    ) {}

    /** Lines with the same product + size + color are merged. */
    public function key(): string
    {
        return "{$this->productId}--{$this->size}--{$this->color}";
    }

    public function withQuantity(int $quantity): self
    {
        return new self($this->productId, $this->size, $this->color, max(1, $quantity));
    }

    /** @return array{productId: string, size: string, color: string, quantity: int} */
    public function toArray(): array
    {
        return [
            'productId' => $this->productId,
            'size' => $this->size,
            'color' => $this->color,
            'quantity' => $this->quantity,
        ];
    }

    /** @param array{productId: string, size: string, color: string, quantity: int} $data */
    public static function fromArray(array $data): self
    {
        return new self($data['productId'], $data['size'], $data['color'], (int) $data['quantity']);
    }
}
