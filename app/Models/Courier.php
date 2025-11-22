<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Courier extends Model
{
    use HasFactory;
    protected $table = 'couriers';
    protected $fillable = ['order_id','delivery_boy_id','courier_name','otp','expected_delivery','status','is_received','user_available','is_return','return_reason','returned_at','user_unavailable_at','received_at'];

    public function order() {
        return $this->belongsTo(Order::class);
    }

    public function deliveryBoy()
    {
        return $this->belongsTo(DeliveryBoy::class);
    }
}
