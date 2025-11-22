<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminRegister extends Model
{
    use HasFactory;
    protected $table = 'adminsregister';
    protected $fillable = ['image','first_name','last_name','email','phone','password'];
}
