<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Popularproduct extends Model
{
    use HasFactory;
    protected $table = 'popular_products';
    protected $fillable = ['p_id','p_image','p_type','p_name','p_price'];
}
