<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customizedproduct extends Model
{
    use HasFactory;
    protected $table = 'customizedproducts';
    protected $fillable = ['image','name','price','details','description','pieces_in_stock','categories','tags','brand','material','size'];
}
