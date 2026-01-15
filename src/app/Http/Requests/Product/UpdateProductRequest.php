<?php

namespace App\Http\Requests\Product;

use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

/**
 * @OA\Schema(
 *     schema="UpdateProductRequest",
 *     @OA\Property(
 *         property="name",
 *         type="string",
 *         maxLength=255,
 *         description="Product name",
 *         example="iPhone 15 Pro Max"
 *     ),
 *     @OA\Property(
 *         property="price",
 *         type="number",
 *         format="float",
 *         description="Product price",
 *         example=1099.99
 *     ),
 *     @OA\Property(
 *         property="category_id",
 *         type="integer",
 *         description="Category ID",
 *         example=1
 *     ),
 *     @OA\Property(
 *         property="in_stock",
 *         type="boolean",
 *         description="Product availability",
 *         example=false
 *     ),
 *     @OA\Property(
 *         property="rating",
 *         type="number",
 *         format="float",
 *         minimum=0,
 *         maximum=5,
 *         description="Product rating (0-5)",
 *         example=4.8
 *     )
 * )
 */
class UpdateProductRequest extends BaseFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $productId = $this->route('id');
        
        return [
            'name' => ['sometimes', 'string', 'max:255', Rule::unique('products', 'name')->ignore($productId)],
            'price' => ['sometimes', 'numeric', 'min:0'],
            'category_id' => ['sometimes', 'integer', 'exists:categories,id'],
            'in_stock' => ['sometimes', 'boolean'],
            'rating' => ['sometimes', 'numeric', 'min:0', 'max:5'],
        ];
    }

    /**
     * Get the product name.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->validated('name');
    }

    /**
     * Get the product price.
     *
     * @return float|null
     */
    public function getPrice(): ?float
    {
        return isset($this->validated()['price']) ? (float) $this->validated('price') : null;
    }

    /**
     * Get the category ID.
     *
     * @return int|null
     */
    public function getCategoryId(): ?int
    {
        return isset($this->validated()['category_id']) ? (int) $this->validated('category_id') : null;
    }

    /**
     * Get the in_stock status.
     *
     * @return bool|null
     */
    public function getInStock(): ?bool
    {
        return isset($this->validated()['in_stock']) ? (bool) $this->validated('in_stock') : null;
    }

    /**
     * Get the product rating.
     *
     * @return float|null
     */
    public function getRating(): ?float
    {
        return isset($this->validated()['rating']) ? (float) $this->validated('rating') : null;
    }
}

