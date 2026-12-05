<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ParkingSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'plate_number',
        'pricing_version_id',
        'pricing_version_rule_id',
        'entry_time',
        'exit_time',
        'entry_handle_by',
        'exit_handle_by',
        'total_charges',
        'payment_method',
        'payment_status',
        'note',
        'updated_by',
    ];

    protected $casts = [
        'entry_time' => 'datetime',
        'exit_time' => 'datetime',
        'total_charges' => 'decimal:2',
    ];

    public function pricingVersion(): BelongsTo
    {
        return $this->belongsTo(PricingVersion::class, 'pricing_version_id');
    }

    public function pricingVersionRule(): BelongsTo
    {
        return $this->belongsTo(PricingVersionRule::class, 'pricing_version_rule_id');
    }

    public function entryHandler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'entry_handle_by');
    }

    public function exitHandler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'exit_handle_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
