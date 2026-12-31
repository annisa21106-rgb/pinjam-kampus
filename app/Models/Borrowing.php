<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'user_id',
        'item_id',
        'start_date',
        'end_date',
        'purpose',
        'rejection_reason',
        'status',
        'pickup_location',
        'pickup_time',
        'picked_up_at',
        'picked_up_by',
        'photo_before',
        'photo_after',
        'return_notes',
        'returned_at',
    ];

    protected $casts = [
        'start_date'   => 'date',
        'end_date'     => 'date',
        'picked_up_at' => 'datetime',
        'returned_at'  => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Borrowing $borrowing) {
            if (empty($borrowing->code)) {
                $borrowing->code = 'PJK-' . strtoupper(Str::random(6));
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function pickedUpBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'picked_up_by');
    }
}
