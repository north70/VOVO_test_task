<?php

namespace App\DTO\Product;

use App\Enums\ProductSortEnum;

readonly class IndexProductDTO
{
    public function __construct(
        public ?string $searchQuery = null,
        public ?float $priceFrom = null,
        public ?float $priceTo = null,
        public ?int $categoryId = null,
        public ?bool $inStock = null,
        public ?float $ratingFrom = null,
        public ?ProductSortEnum $sort = null,
        public int $perPage = 15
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
            searchQuery: $data['q'] ?? null,
            priceFrom: isset($data['price_from']) ? (float) $data['price_from'] : null,
            priceTo: isset($data['price_to']) ? (float) $data['price_to'] : null,
            categoryId: isset($data['category_id']) ? (int) $data['category_id'] : null,
            inStock: isset($data['in_stock']) ? (bool) $data['in_stock'] : null,
            ratingFrom: isset($data['rating_from']) ? (float) $data['rating_from'] : null,
            sort: $data['sort'] ?? null,
            perPage: isset($data['per_page']) ? (int) $data['per_page'] : 15
        );
    }
}

