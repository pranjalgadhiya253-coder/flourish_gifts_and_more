<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Giftboxhampers extends Model
{
    use HasFactory;
    protected $table = 'giftboxhampers';
    protected $fillable = ['image','name','price','details','items','pieces_in_stock','categories','tags','brand','theme','size'];
}
