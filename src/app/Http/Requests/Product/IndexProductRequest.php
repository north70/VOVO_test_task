<?php

namespace App\Http\Requests\Product;

use App\Enums\ProductSortEnum;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

class IndexProductRequest extends BaseFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'q' => ['sometimes', 'string', 'max:255'],
            'price_from' => ['sometimes', 'numeric', 'min:0'],
            'price_to' => ['sometimes', 'numeric', 'min:0', Rule::when(request()->has('price_from'), ['gte:price_from'])],
            'category_id' => ['sometimes', 'integer'],
            'in_stock' => ['sometimes', 'boolean'],
            'rating_from' => ['sometimes', 'numeric', 'min:0', 'max:5'],
            'sort' => ['sometimes', 'string', Rule::in(ProductSortEnum::values())],
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ];
    }

    /**
     * Get search query
     *
     * @return string|null
     */
    public function getSearchQuery(): ?string
    {
        return $this->validated('q');
    }

    /**
     * Get price from
     *
     * @return float|null
     */
    public function getPriceFrom(): ?float
    {
        return isset($this->validated()['price_from']) ? (float) $this->validated('price_from') : null;
    }

    /**
     * Get price to
     *
     * @return float|null
     */
    public function getPriceTo(): ?float
    {
        return isset($this->validated()['price_to']) ? (float) $this->validated('price_to') : null;
    }

    /**
     * Get category ID
     *
     * @return int|null
     */
    public function getCategoryId(): ?int
    {
        return isset($this->validated()['category_id']) ? (int) $this->validated('category_id') : null;
    }

    /**
     * Get in stock filter
     *
     * @return bool|null
     */
    public function getInStock(): ?bool
    {
        return isset($this->validated()['in_stock']) ? (bool) $this->validated('in_stock') : null;
    }

    /**
     * Get rating from
     *
     * @return float|null
     */
    public function getRatingFrom(): ?float
    {
        return isset($this->validated()['rating_from']) ? (float) $this->validated('rating_from') : null;
    }

    /**
     * Get sort order
     *
     * @return ProductSortEnum|null
     */
    public function getSort(): ?ProductSortEnum
    {
        $sort = $this->validated('sort');
        return $sort ? ProductSortEnum::tryFromString($sort) : null;
    }

    /**
     * Get per page
     *
     * @return int
     */
    public function getPerPage(): int
    {
        return (int) ($this->validated('per_page') ?? 15);
    }
}

