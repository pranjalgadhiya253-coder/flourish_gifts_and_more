<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryBoy extends Model
{
    use HasFactory;
    protected $table = 'delivery_boys';
    protected $fillable = ['name', 'email', 'phone','vehicle_number','area_served','status'
];

    public function couriers()
    {
        return $this->hasMany(Courier::class);
    }
}
