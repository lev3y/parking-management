<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PricingVersion extends Model
{
    use HasFactory;

    // This table only has created_at, not updated_at
    const UPDATED_AT = null;

    protected $fillable = [
        'version_name',
        'change_summany',
        'is_current',
        'created_by',
    ];

    protected $casts = [
        'is_current' => 'boolean',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created-by');
    }

    public function pricingVersionRules(): HasMany
    {
        return $this->hasMany(PricingVersionRule::class, 'pricing_version_id');
    }
}
