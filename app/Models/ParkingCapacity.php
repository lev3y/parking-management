<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ParkingCapacity extends Model
{
    use HasFactory;

    protected $table = 'parking_capacity';

    protected $fillable = [
        'total_spaces',
        'Unavailable_spaces',
        'updated_by',
    ];

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
