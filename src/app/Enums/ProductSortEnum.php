<?php

namespace App\Enums;

enum ProductSortEnum: string
{
    case PRICE_ASC = 'price_asc';
    case PRICE_DESC = 'price_desc';
    case RATING_DESC = 'rating_desc';
    case NEWEST = 'newest';

    /**
     * Get all enum values as array
     *
     * @return array<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Try to create enum from string value
     *
     * @param string|null $value
     * @return self|null
     */
    public static function tryFromString(?string $value): ?self
    {
        if ($value === null) {
            return null;
        }

        return self::tryFrom($value);
    }
}

