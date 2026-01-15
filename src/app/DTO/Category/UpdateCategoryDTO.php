<?php

namespace App\DTO\Category;

readonly class UpdateCategoryDTO
{
    public function __construct(
        public string $name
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
            name: $data['name']
        );
    }

    /**
     * Convert to array
     *
     * @return array<string, string>
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
        ];
    }
}

