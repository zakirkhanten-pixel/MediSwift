<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    protected $fillable = [
        'category_id', 'manufacturer_id', 'name', 'generic_name', 'description', 
        'dosage_form', 'strength', 'pack_size', 'sku', 'image', 
        'requires_prescription', 'side_effects', 'usage_instructions', 
        'storage_conditions', 'status'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function manufacturer()
    {
        return $this->belongsTo(Manufacturer::class);
    }

    public function inventories()
    {
        return $this->hasMany(PharmacyInventory::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
