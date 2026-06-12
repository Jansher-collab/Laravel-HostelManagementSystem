<?php
// app/Models/Complaint.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Complaint extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'complaint_type',
        'description',
        'complaint_date',
        'status',
        'resolution_note',
        'resolved_date',
    ];

    protected $casts = [
        'complaint_date' => 'date',
        'resolved_date'  => 'date',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('complaint_type', 'like', "%{$search}%")
              ->orWhere('status', 'like', "%{$search}%")
              ->orWhereHas('student', fn($s) => $s->where('name', 'like', "%{$search}%"));
        });
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending'     => 'warning',
            'in_progress' => 'info',
            'resolved'    => 'success',
            'rejected'    => 'danger',
            default       => 'secondary',
        };
    }
}