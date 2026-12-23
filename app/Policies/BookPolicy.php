<?php

namespace App\Policies;

use App\Models\Book;
use App\Models\User;

class BookPolicy
{
    public function delete(User $user, Book $record): bool
    {
        return ! $record->borrowings()->exists();
    }
}
