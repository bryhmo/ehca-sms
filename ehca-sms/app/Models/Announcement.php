<?php

namespace App\Models;

use App\Enums\TargetAudience;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Announcement extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'announcements';

    protected $fillable = [
        'title',
        'body',
        'author_id',
        'target_audience',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'target_audience' => TargetAudience::class,
            'published_at'    => 'datetime',
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
