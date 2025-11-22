<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Register;
use App\Models\AdminRegister;

class RegisterController extends Controller
{
    public function create()
    {
        return view('users.pages.registerform');
    }
    public function usersregister_store(Request $request)
    {
        $request->validate([
        'first_name' => ['required', 'regex:/^[a-zA-Z\s\-\'\.]+$/'],
        'last_name' => ['required', 'regex:/^[a-zA-Z\s\-\'\.]+$/'],
        'phone' => ['required', 'digits:10', 'regex:/^[0-9]+$/'],
        'email' => ['required','email','unique:usersregister,email','regex:/^(?=.*[a-zA-Z])(?=.*[\@\.\_\-]).+$/'],
        'password' => 'required',
        'confirm_password' => 'required|same:password',
        'address' => 'required'
    ]);

    $data = Register::create($request->all());
    echo $data->save();
    return redirect('login_form');
    }

    //Admin registration form

    public function admin_register_create()
    {
        return view('admin.pages.registerform');
    }
    public function adminregister_store(Request $request)
    {
        $request->validate([
        'first_name' => ['required', 'regex:/^[a-zA-Z\s\-\'\.]+$/'],
        'last_name' => ['required', 'regex:/^[a-zA-Z\s\-\'\.]+$/'],
        'phone' => ['required', 'digits:10', 'regex:/^[0-9]+$/'],
        'email' => ['required','email','unique:adminsregister,email','regex:/^(?=.*[a-zA-Z])(?=.*[\@\.\_\-]).+$/'],
        'password' => 'required',
    ]);

    $data = AdminRegister::create($request->all());
    if($request->hasfile('image')){
        $file = $request->file('image');
        $extension = $file->getClientOriginalName();
        $filename = $extension;
        $file->move('images/admins/',$filename);
        $data->image = $filename;
    }
    echo $data->save();
    return redirect('dashboard');
    }
    public function admin_edit($id)
    {
        $data = AdminRegister::find($id);
        return view('admin.pages.admin_edit_form',compact('data'));
    }
    public function admin_update(Request $request)
    {
        $adminall = $request->all();
        if($request->hasfile('image')){
            $file = $request->file('image');
            $extension = $file->getClientOriginalName();
            $filename = $extension;
            $file->move('images/admins/',$filename);
            $adminall['image'] = $filename;
        }
        else{
            $adminall['image'] = $request['current_image'];
        }
        $data = AdminRegister::updateOrCreate(
            ['id' => $request['id']],
            $adminall
        );
        $data = AdminRegister::all();
        return redirect('dashboard');
    }
    public function admin_delete($id)
    {
        $data = AdminRegister::where('id',$id)->delete();
        $data = AdminRegister::all();
        return redirect('dashboard');
    }
}

