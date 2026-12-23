<?php

namespace App\Enums;

class LibraryEnums
{
    public static function getCategoryStatusOptions(): array
    {
        return [
            'Active' => 'Active',
            'Inactive' => 'Inactive',
        ];
    }

    public static function getBorrowingStatusOptions(): array
    {
        return [
            'Borrowed' => 'Borrowed',
            'Returned' => 'Returned',
        ];
    }
}
