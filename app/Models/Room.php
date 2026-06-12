<?php
// app/Models/Room.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'hostel_block_id',
        'room_number',
        'capacity',
        'occupied_beds',
        'status',
    ];

    protected $casts = [
        'capacity'      => 'integer',
        'occupied_beds' => 'integer',
    ];

    public function hostelBlock(): BelongsTo
    {
        return $this->belongsTo(HostelBlock::class);
    }

    public function roomAllocations(): HasMany
    {
        return $this->hasMany(RoomAllocation::class);
    }

    public function activeAllocations(): HasMany
    {
        return $this->hasMany(RoomAllocation::class)->where('status', 'active');
    }

    // Computed attributes
    public function getAvailableBedsAttribute(): int
    {
        return max(0, $this->capacity - $this->occupied_beds);
    }

    public function getOccupancyPercentAttribute(): float
    {
        if ($this->capacity === 0) return 0;
        return round(($this->occupied_beds / $this->capacity) * 100, 1);
    }

    // Scope
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('room_number', 'like', "%{$search}%")
              ->orWhereHas('hostelBlock', fn($b) => $b->where('block_name', 'like', "%{$search}%"));
        });
    }
}