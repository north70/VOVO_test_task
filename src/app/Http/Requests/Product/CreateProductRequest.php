<?php

namespace App\Http\Requests\Product;

use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

/**
 * @OA\Schema(
 *     schema="CreateProductRequest",
 *     required={"name", "price", "category_id"},
 *     @OA\Property(
 *         property="name",
 *         type="string",
 *         maxLength=255,
 *         description="Product name",
 *         example="iPhone 15 Pro"
 *     ),
 *     @OA\Property(
 *         property="price",
 *         type="number",
 *         format="float",
 *         description="Product price",
 *         example=999.99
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
 *         example=true
 *     ),
 *     @OA\Property(
 *         property="rating",
 *         type="number",
 *         format="float",
 *         minimum=0,
 *         maximum=5,
 *         description="Product rating (0-5)",
 *         example=4.5
 *     )
 * )
 */
class CreateProductRequest extends BaseFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:products,name'],
            'price' => ['required', 'numeric', 'min:0'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'in_stock' => ['sometimes', 'boolean'],
            'rating' => ['sometimes', 'numeric', 'min:0', 'max:5'],
        ];
    }

    /**
     * Get the product name.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->validated('name');
    }

    /**
     * Get the product price.
     *
     * @return float
     */
    public function getPrice(): float
    {
        return (float) $this->validated('price');
    }

    /**
     * Get the category ID.
     *
     * @return int
     */
    public function getCategoryId(): int
    {
        return (int) $this->validated('category_id');
    }

    /**
     * Get the in_stock status.
     *
     * @return bool
     */
    public function getInStock(): bool
    {
        return (bool) ($this->validated('in_stock') ?? true);
    }

    /**
     * Get the product rating.
     *
     * @return float
     */
    public function getRating(): float
    {
        return (float) ($this->validated('rating') ?? 0);
    }
}

