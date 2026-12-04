<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Allowed mass assignment
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Define how to convert model attributes when reading/writing
    protected $casts = [
        'is_active' => 'boolean',
        'password' => 'hashed',
    ];

    // Eloquent relationship definition
    public function pricingRulesCreated(): HasMany
    {
        return $this->hasMany(PricingRule::class, 'created_by');
    }

    public function pricingRulesUpdated(): HasMany
    {
        return $this->hasMany(PricingRule::class, 'updated_by');
    }

    public function pricingRulesDeleted(): HasMany
    {
        return $this->hasMany(PricingRule::class, 'deleted_by');
    }

    // A user can create multiple pricing versions and the foreign key is created by in the pricing version table
    public function pricingVersions(): HasMany
    {
        return $this->hasMany(PricingVersion::class, 'created_by');
    }

    public function parkingSessionsEntered(): HasMany
    {
        return $this->hasMany(ParkingSession::class, 'entry_handle_by');
    }

    public function parkingSessionsExited(): HasMany
    {
        return $this->hasMany(ParkingSession::class, 'exit_handle_by');
    }

    public function parkingCapacityUpdates(): HasOne
    {
        return $this->hasOne(ParkingCapacity::class, 'updated_by');
    }
}
