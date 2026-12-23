<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;

class Borrowing extends Model
{
    protected $fillable = [
        'borrower_name',
        'book_id',
        'borrow_date',
        'due_date',
        'return_date',
    ];

    protected function casts(): array
    {
        return [
            'borrow_date' => 'date',
            'due_date' => 'date',
            'return_date' => 'date',
        ];
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    protected static function booted(): void
    {
        static::saving(function (Borrowing $loan) {
            $loan->status = $loan->return_date ? 'Returned' : 'Borrowed';

            if ($loan->return_date || ($loan->exists && ! $loan->isDirty(['book_id', 'return_date']))) {
                return;
            }

            $book = Book::findOrFail($loan->book_id);
            if (! $book->availability || $book->openLoans()->count() >= $book->quantity) {
                throw ValidationException::withMessages([
                    'data.book_id' => 'This book has no copies available for lending.',
                ]);
            }
        });
    }
}
