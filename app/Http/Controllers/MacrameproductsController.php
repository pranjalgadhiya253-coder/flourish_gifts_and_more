<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Macrameproduct;
use App\Models\Comment;
use Illuminate\Support\Facades\Schema;

class MacrameproductsController extends Controller
{
    public function macrameproducts_create()
    {
        $data = Macrameproduct::all();
        return view('users.pages.macrameproductspage',compact('data'));
    }
    public function macrame_details($id)
    {
        $data = Macrameproduct::find($id);
        $comments = Comment::where('product_id', $id)
                       ->where('product_type', 'macrame')
                       ->latest() 
                       ->take(3) 
                       ->get();
        return view('users.pages.macrameproductsdetailpage',compact('data','comments'));
    }

    //Macrame products crud
    public function macrameproducts_crud()
    {
        $data = Macrameproduct::all();
        return view('admin.pages.macrameproducts_crud',compact('data'));
    }
    public function macrameproducts_addnew_form()
    {
        return view('admin.pages.macrameproducts_addnew_form');
    }
    public function macrame_store(Request $request)
    {
        $request->validate([
        '*' => 'required',
        'name' => ['required', 'regex:/^[a-zA-Z\s\-\'\.]+$/'],
        'pieces_in_stock' => 'required|numeric',
        'price' => 'required|numeric'
    ]);

    $data = Macrameproduct::create($request->all());
    if($request->hasfile('image')){
        $file = $request->file('image');
        $extension = $file->getClientOriginalName();
        $filename = $extension;
        $file->move('images/macrameproducts/',$filename);
        $data->image = $filename;
    }
    echo $data->save();
    return redirect('macrameproducts_crud');
    }
    public function macrame_edit($id)
    {
        $data = Macrameproduct::find($id);
        return view('admin.pages.macrameproducts_edit_form',compact('data'));
    }
    public function macrame_update(Request $request)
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
            $file->move('images/macrameproducts/',$filename);
            $adminall['image'] = $filename;
        }
        else{
            $adminall['image'] = $request['current_image'];
        }
        $data = Macrameproduct::updateOrCreate(
            ['id' => $request['id']],
            $adminall
        );
        $data = Macrameproduct::all();
        return redirect('macrameproducts_crud');
    }
    public function macrame_delete($id)
    {
        $data = Macrameproduct::where('id',$id)->delete();
        $data = Macrameproduct::all();
        return redirect('macrameproducts_crud');
    }
}