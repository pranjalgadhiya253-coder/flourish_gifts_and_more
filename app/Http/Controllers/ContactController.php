<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contacts;

class ContactController extends Controller
{
    public function create()
    {
        return view('users.pages.contactus');
    }
    public function contact_store(Request $request)
    {
        $request->validate([
        'user_name' => ['required', 'regex:/^[a-zA-Z\s\-\'\.]+$/'],
        'user_email' => ['required','email','regex:/^(?=.*[a-zA-Z])(?=.*[\@\.\_\-]).+$/'],
        'user_phone' => ['required', 'digits:10', 'regex:/^[0-9]+$/'],
    ]);

    $data = Contacts::create($request->all());
    echo $data->save();
    return redirect('contact_us');
    }

    //Contact Us Crud
    public function contact_crud()
    {
        $data = Contacts::all();
        return view('admin.pages.contactus_crud',compact('data'));
    }
    public function contat_delete($id)
    {
        $data = Contacts::where('id',$id)->delete();
        $data = Contacts::all();
        return redirect('contactus_crud');
    }
}
