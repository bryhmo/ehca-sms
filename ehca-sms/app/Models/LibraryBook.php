<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LibraryBook extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'library_books';

    protected $fillable = [
        'title',
        'author',
        'isbn',
        'category',
        'total_quantity',
        'available_quantity',
    ];

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function borrowings(): HasMany
    {
        return $this->hasMany(BookBorrowing::class, 'book_id');
    }

    // -------------------------------------------------------------------------
    // Methods
    // -------------------------------------------------------------------------

    /**
     * Determine whether the book has copies available for borrowing.
     */
    public function isAvailable(): bool
    {
        return $this->available_quantity > 0 && $this->total_quantity > 0;
    }
}
