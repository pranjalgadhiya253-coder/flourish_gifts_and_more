<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Beautyandgrooming extends Model
{
    use HasFactory;
    protected $table = 'beautyandgrooming';
    protected $fillable = ['image','name','price','details','items','pieces_in_stock','categories','tags','brand','theme','size'];
}
