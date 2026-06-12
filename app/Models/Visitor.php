<?php
// app/Models/Visitor.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Visitor extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'visitor_name',
        'cnic',
        'phone',
        'relation',
        'visit_date',
        'check_in',
        'check_out',
        'purpose',
    ];

    protected $casts = [
        'visit_date' => 'date',
        'check_in'   => 'datetime',
        'check_out'  => 'datetime',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function getDurationAttribute(): ?string
    {
        if ($this->check_out) {
            $diff = $this->check_in->diff($this->check_out);
            return $diff->h . 'h ' . $diff->i . 'm';
        }
        return 'Still inside';
    }
}