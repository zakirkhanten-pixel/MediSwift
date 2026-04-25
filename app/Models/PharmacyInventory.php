<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PharmacyInventory extends Model
{
    protected $table = 'pharmacy_inventory';

    protected $fillable = [
        'pharmacy_id', 'medicine_id', 'price', 'stock_quantity', 
        'reorder_level', 'expiry_date', 'batch_number', 
        'availability_status', 'last_restocked_at'
    ];

    public function pharmacy()
    {
        return $this->belongsTo(Pharmacy::class);
    }

    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }
}
