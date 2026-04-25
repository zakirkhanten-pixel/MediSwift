<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pharmacy extends Model
{
    protected $fillable = [
        'user_id', 'pharmacy_name', 'license_number', 'phone', 'email', 
        'address', 'city', 'state', 'postal_code', 'latitude', 
        'longitude', 'opening_hours', 'status', 'verified_at'
    ];

    public function getNameAttribute()
    {
        return $this->pharmacy_name;
    }

    protected $casts = [
        'opening_hours' => 'array',
        'verified_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function inventory()
    {
        return $this->hasMany(PharmacyInventory::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
