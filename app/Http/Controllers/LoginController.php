<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Register;
use App\Models\AdminRegister;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function create()
    {
        return view('users.pages.loginform');
    }
    public function user_login_show(Request $request)
    {
        $request->validate([
            'email' => ['required','email','regex:/^(?=.*[a-zA-Z])(?=.*[\@\.\_\-]).+$/'],
            'password' => 'required',
        ]);
        
        $user = Register::where('email', $request->email)->first();

        if ($user && $user->password === $request->password) {
            $request->session()->put('user', $user->id);
            $request->session()->put('user1', $user->email);
            $request->session()->put('useraddress', $user->address);
            $request->session()->put('userphone', $user->phone);
            $request->session()->put('userfirstname', $user->first_name);
            $request->session()->put('userlastname', $user->last_name);
            
            return redirect('home');
        }

        return redirect('login_form')->withErrors('Login details are not valid');
    }
    public function users_logout(Request $request)
    {
        $request->session()->forget('user');
        return redirect('login_form');
    }

    //user profile page
    public function userprofile(Request $request)
    {
        $userId = $request->session()->get('user');
        if ($userId) {
            $user = Register::find($userId);
            if ($user) {
                return view('users.pages.userprofilepage', ['user' => $user]);
            }
        }
        return redirect('login_form')->withErrors('User not found');
    }
    public function userprofile_edit(Request $request)
    {
        $userId = $request->session()->get('user');
        if ($userId) {
            $user = Register::find($userId);
            if ($user) {
                return view('users.pages.userprofile_edit', ['user' => $user]);
            }
        }
        return redirect('login_form')->withErrors('User not found');
    }
    public function userprofile_update(Request $request)
    {
        $userId = $request->session()->get('user');

        if ($userId) {
            $user = Register::find($userId);

            if ($user) {
                $validated = $request->validate([
                    'first_name' => ['required', 'regex:/^[a-zA-Z\s\-\'\.]+$/'],
                    'last_name' => ['required', 'regex:/^[a-zA-Z\s\-\'\.]+$/'],
                    'email' => ['required','email','regex:/^(?=.*[a-zA-Z])(?=.*[\@\.\_\-]).+$/'],
                    'phone' => ['required', 'digits:10', 'regex:/^[0-9]+$/'],
                    'image' => 'nullable|in:1,2,3,4,5',
                ]);

                $user->update(array_merge($validated, [
                    'twitter' => $request->input('twitter'),
                    'facebook' => $request->input('facebook'),
                    'instagram' => $request->input('instagram'),
                    'linkedin' => $request->input('linkedin'),
                    'address' => $request->input('address'),
                ]));

                return redirect()->route('userprofile')->with('success', 'Profile updated successfully!');
            }
        }

        return redirect('login_form')->withErrors('User not found');
    }

    //Admin Login form

    public function admin_login_create()
    {
        return view('admin.pages.loginform');
    }
    public function admin_login_show(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        
        $admin = AdminRegister::where('email', $request->email)->first();

        if ($admin && $admin->password === $request->password) {
            $request->session()->put('admin', $admin->id);
            $request->session()->put('first_name', $admin->first_name);
            $request->session()->put('last_name', $admin->last_name);
            $request->session()->put('adminimage', 'images/admins/' . $admin->image);
            return redirect('dashboard');
        }

        return redirect('admin_login')->withErrors('Login details are not valid');
    }
    public function admin_logout(Request $request)
    {
        $request->session()->forget('admin');
        return redirect('admin_login');
    }
}
