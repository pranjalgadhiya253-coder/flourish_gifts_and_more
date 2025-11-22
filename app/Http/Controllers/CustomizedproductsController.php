<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customizedproduct;
use App\Models\Comment;

class CustomizedproductsController extends Controller
{
    public function customizedproducts_create()
    {
        $data = Customizedproduct::all();
        return view('users.pages.customizedproductspage',compact('data'));
    }
    public function customizedproduct_details($id)
    {
        $data = Customizedproduct::find($id);
        $comments = Comment::where('product_id', $id)
                       ->where('product_type', 'customized')
                       ->latest() 
                       ->take(3) 
                       ->get();
        return view('users.pages.customizedproductsdetailpage',compact('data','comments'));
    }

    //Customized products crud
    public function customizedproducts_crud()
    {
        $data = Customizedproduct::all();
        return view('admin.pages.customizedproducts_crud',compact('data'));
    }
    public function customizedproducts_addnew_form()
    {
        return view('admin.pages.customizedproducts_addnew_form');
    }
    public function custom_store(Request $request)
    {
        $request->validate([
        '*' => 'required',
        'name' => ['required', 'regex:/^[a-zA-Z\s\-\'\.]+$/'],
        'pieces_in_stock' => 'required|numeric',
        'price' => 'required|numeric'
    ]);

    $data = Customizedproduct::create($request->all());
    if($request->hasfile('image')){
        $file = $request->file('image');
        $extension = $file->getClientOriginalName();
        $filename = $extension;
        $file->move('images/customizedproducts/',$filename);
        $data->image = $filename;
    }
    echo $data->save();
    return redirect('customizedproducts_crud');
    }
    public function customizedproducts_edit($id)
    {
        $data = Customizedproduct::find($id);
        return view('admin.pages.customizedproducts_edit_form',compact('data'));
    }
    public function customizedproducts_update(Request $request)
    {
        $request->validate([
        '*' => 'required',
        'name' => ['required', 'regex:/^[a-zA-Z\s\-\'\.]+$/'],
        'pieces_in_stock' => 'required|numeric',
        'price' => 'required|numeric'
    ]);

        $adminall = $request->all();
        if($request->hasfile('image')){
            $file = $request->file('image');
            $extension = $file->getClientOriginalName();
            $filename = $extension;
            $file->move('images/customizedproducts/',$filename);
            $adminall['image'] = $filename;
        }
        else{
            $adminall['image'] = $request['current_image'];
        }
        $data = Customizedproduct::updateOrCreate(
            ['id' => $request['id']],
            $adminall
        );
        $data = Customizedproduct::all();
        return redirect('customizedproducts_crud');
    }
    public function customizedproducts_delete($id)
    {
        $data = Customizedproduct::where('id',$id)->delete();
        $data = Customizedproduct::all();
        return redirect('customizedproducts_crud');
    }
}
