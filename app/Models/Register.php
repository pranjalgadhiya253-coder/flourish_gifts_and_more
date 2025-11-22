<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Register extends Model
{
    use HasFactory;
    protected $table = 'usersregister';
    protected $fillable = ['image','first_name','last_name','email','phone','password','confirm_password','address'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
