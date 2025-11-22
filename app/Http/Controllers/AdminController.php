<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AdminRegister;
use App\Models\Register;

class AdminController extends Controller
{
    public function create()
    {
        $data = AdminRegister::all();
        $total_users = Register::count();
        return view('admin.pages.dashboard',compact('data','total_users'));
    }
    public function adminprofile($id)
    {
        $data = AdminRegister::find($id);
        return view('admin.pages.adminprofilepage',compact('data'));
    }
}
