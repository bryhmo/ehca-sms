<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class BookBorrowing extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'book_borrowings';

    protected $fillable = [
        'library_card_id',
        'book_id',
        'borrow_date',
        'expected_return_date',
        'actual_return_date',
        'is_returned',
        'fine_amount',
        'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'borrow_date'          => 'date',
            'expected_return_date' => 'date',
            'actual_return_date'   => 'date',
            'is_returned'          => 'boolean',
            'fine_amount'          => 'decimal:2',
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function libraryCard(): BelongsTo
    {
        return $this->belongsTo(LibraryCard::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(LibraryBook::class, 'book_id');
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    // -------------------------------------------------------------------------
    // Methods
    // -------------------------------------------------------------------------

    /**
     * Determine whether this borrowing is overdue.
     */
    public function isOverdue(): bool
    {
        return ! $this->is_returned
            && $this->expected_return_date !== null
            && $this->expected_return_date->lt(Carbon::today());
    }
}
