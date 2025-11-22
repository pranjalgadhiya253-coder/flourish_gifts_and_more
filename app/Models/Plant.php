<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Plant extends Model
{
    use HasFactory;
    protected $table = 'plants';
    protected $fillable = ['image','name','price','details','description','pieces_in_stock','categories','tags','bloom_time','maintenance','fragrance'];
}
