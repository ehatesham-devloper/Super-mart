<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
     protected $fillable = [
        'user_id','address_id','subtotal','discount_amount','shipping_amount','total',
        'payment_method','payment_status','order_status','placed_at'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function items() {
        return $this->hasMany(OrderItem::class);
    }

    public function address() {
        return $this->belongsTo(Address::class);
    }
}
