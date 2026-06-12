<?php
// app/Models/HostelBlock.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HostelBlock extends Model
{
    use HasFactory;

    protected $fillable = ['block_name', 'description'];

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }

    public function getTotalRoomsAttribute(): int
    {
        return $this->rooms()->count();
    }

    public function getAvailableRoomsAttribute(): int
    {
        return $this->rooms()->where('status', 'available')->count();
    }
}