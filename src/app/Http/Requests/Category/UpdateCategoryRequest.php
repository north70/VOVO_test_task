<?php

namespace App\Http\Requests\Category;

use App\Http\Requests\BaseFormRequest;

/**
 * @OA\Schema(
 *     schema="UpdateCategoryRequest",
 *     required={"name"},
 *     @OA\Property(
 *         property="name",
 *         type="string",
 *         maxLength=255,
 *         description="Category name",
 *         example="Updated Electronics"
 *     )
 * )
 */
class UpdateCategoryRequest extends BaseFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
        ];
    }

    /**
     * Get the category name.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->validated('name');
    }
}

