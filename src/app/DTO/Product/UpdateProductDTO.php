<?php

namespace App\DTO\Product;

readonly class UpdateProductDTO
{
    public function __construct(
        public ?string $name = null,
        public ?float $price = null,
        public ?int $categoryId = null,
        public ?bool $inStock = null,
        public ?float $rating = null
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
            name: $data['name'] ?? null,
            price: isset($data['price']) ? (float) $data['price'] : null,
            categoryId: isset($data['category_id']) ? (int) $data['category_id'] : null,
            inStock: isset($data['in_stock']) ? (bool) $data['in_stock'] : null,
            rating: isset($data['rating']) ? (float) $data['rating'] : null
        );
    }

    /**
     * Convert to array (only non-null values)
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        
        if ($this->name !== null) {
            $data['name'] = $this->name;
        }
        if ($this->price !== null) {
            $data['price'] = $this->price;
        }
        if ($this->categoryId !== null) {
            $data['category_id'] = $this->categoryId;
        }
        if ($this->inStock !== null) {
            $data['in_stock'] = $this->inStock;
        }
        if ($this->rating !== null) {
            $data['rating'] = $this->rating;
        }
        
        return $data;
    }
}

