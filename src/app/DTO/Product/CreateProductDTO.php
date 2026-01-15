<?php

namespace App\DTO\Product;

readonly class CreateProductDTO
{
    public function __construct(
        public string $name,
        public float $price,
        public int $categoryId,
        public bool $inStock,
        public float $rating
    ) {
    }

    /**
     * Create DTO from array
     *
     * @param array<string, mixed> $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            price: (float) $data['price'],
            categoryId: (int) $data['category_id'],
            inStock: (bool) ($data['in_stock'] ?? true),
            rating: (float) ($data['rating'] ?? 0)
        );
    }

    /**
     * Convert to array
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'price' => $this->price,
            'category_id' => $this->categoryId,
            'in_stock' => $this->inStock,
            'rating' => $this->rating,
        ];
    }
}

