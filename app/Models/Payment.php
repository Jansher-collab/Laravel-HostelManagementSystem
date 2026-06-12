<?php
// app/Models/Payment.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'amount',
        'month',
        'payment_date',
        'payment_status',
        'transaction_id',
        'remarks',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'amount'       => 'decimal:2',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('month', 'like', "%{$search}%")
              ->orWhere('payment_status', 'like', "%{$search}%")
              ->orWhereHas('student', fn($s) => $s->where('name', 'like', "%{$search}%"));
        });
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->payment_status) {
            'paid'    => 'success',
            'pending' => 'warning',
            'overdue' => 'danger',
            default   => 'secondary',
        };
    }
}