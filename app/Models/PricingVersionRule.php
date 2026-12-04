<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PricingVersionRule extends Model
{
    use HasFactory;

    const UPDATED_AT = null;

    protected $fillable = [
        'pricing_version_id',
        'category',
        'first_two_hours_rate',
        'subsequent_hour_rate',
        'max_daily_rate',
    ];

    protected $casts = [
        'first_two_hours_rate' => 'decimal:2',
        'subsequent_hour_rate' => 'decimal:2',
        'max_daily_rate' => 'decimal:2',
    ];

    public function pricingVersion(): BelongsTo
    {
        return $this->belongsTo(PricingVersion::class, 'pricing_version_id');
    }
}
