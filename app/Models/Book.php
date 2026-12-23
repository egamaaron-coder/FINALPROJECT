<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    protected $fillable = [
        'title',
        'author',
        'isbn',
        'category_id',
        'description',
        'publication_date',
        'quantity',
        'availability',
    ];

    protected function casts(): array
    {
        return [
            'availability' => 'boolean',
            'publication_date' => 'date',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }

    public function openLoans(): HasMany
    {
        return $this->borrowings()->whereNull('return_date');
    }
}
