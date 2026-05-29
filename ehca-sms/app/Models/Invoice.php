<?php

namespace App\Models;

use App\Enums\InvoiceStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'invoices';

    protected $fillable = [
        'invoice_number',
        'student_id',
        'fee_structure_id',
        'academic_session_id',
        'term_id',
        'total_amount',
        'amount_paid',
        'outstanding_balance',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'total_amount'        => 'decimal:2',
            'amount_paid'         => 'decimal:2',
            'outstanding_balance' => 'decimal:2',
            'status'              => InvoiceStatus::class,
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function feeStructure(): BelongsTo
    {
        return $this->belongsTo(FeeStructure::class);
    }

    public function academicSession(): BelongsTo
    {
        return $this->belongsTo(AcademicSession::class);
    }

    public function term(): BelongsTo
    {
        return $this->belongsTo(Term::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    // -------------------------------------------------------------------------
    // Methods
    // -------------------------------------------------------------------------

    /**
     * Recalculate the outstanding balance and update the invoice status.
     */
    public function recalculateBalance(): void
    {
        $this->outstanding_balance = $this->total_amount - $this->amount_paid;

        if ($this->outstanding_balance <= 0) {
            $this->status = InvoiceStatus::Paid;
        } elseif ($this->amount_paid > 0) {
            $this->status = InvoiceStatus::Partial;
        } else {
            $this->status = InvoiceStatus::Unpaid;
        }

        $this->save();
    }
}
