<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'orders';
    protected $fillable = ['user_id','total_amount','total_items','product_info','payment_method','upi_id','status','order_date','cancel_reason','deleted_at'];

    public function courier()
    {
        return $this->hasOne(Courier::class);
    }
    public function register()
    {
        return $this->belongsTo(Register::class,'user_id');
    }
}
