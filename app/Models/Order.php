<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'customer_id', 'pharmacy_id', 'total_amount', 
        'delivery_fee', 'discount_amount', 'grand_total', 'payment_method', 
        'payment_status', 'order_status', 'delivery_address', 'delivery_phone', 
        'delivery_city', 'delivery_latitude', 'delivery_longitude', 
        'prescription_required', 'prescription_file', 'prescription_verified_at', 
        'special_instructions', 'estimated_delivery', 'delivered_at', 
        'cancelled_at', 'cancellation_reason'
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function pharmacy()
    {
        return $this->belongsTo(Pharmacy::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
