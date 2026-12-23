<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;

class CategoryPolicy
{
    public function delete(User $user, Category $record): bool
    {
        return ! $record->books()->exists();
    }
}
