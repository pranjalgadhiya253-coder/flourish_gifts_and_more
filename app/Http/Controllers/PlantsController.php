<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Plant;
use App\Models\Comment;

class PlantsController extends Controller
{
    public function plants_create()
    {
        $data = Plant::all();
        return view('users.pages.plantspage',compact('data'));
    }
    public function plant_details($id)
    {
        $data = Plant::find($id);
        $comments = Comment::where('product_id', $id)
                       ->where('product_type', 'plant')
                       ->latest() 
                       ->take(3) 
                       ->get();
        return view('users.pages.plantsdetailpage',compact('data','comments'));
    }

    //Plants crud
    public function plants_crud()
    {
        $data = Plant::all();
        return view('admin.pages.plants_crud',compact('data'));
    }
    public function plants_addnew_form()
    {
        return view('admin.pages.plants_addnew_form');
    }
    public function plants_store(Request $request)
    {
        $request->validate([
        '*' => 'required',
        'name' => ['required', 'regex:/^[a-zA-Z\s\-\'\.]+$/'],
        'pieces_in_stock' => 'required|numeric',
        'price' => 'required|numeric'
    ]);

    $data = Plant::create($request->all());
    if($request->hasfile('image')){
        $file = $request->file('image');
        $extension = $file->getClientOriginalName();
        $filename = $extension;
        $file->move('images/plants/',$filename);
        $data->image = $filename;
    }
    echo $data->save();
    return redirect('plants_crud');
    }
    public function plants_edit($id)
    {
        $data = Plant::find($id);
        return view('admin.pages.plants_edit_form',compact('data'));
    }
    public function plants_update(Request $request)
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
            $file->move('images/plants/',$filename);
            $adminall['image'] = $filename;
        }
        else{
            $adminall['image'] = $request['current_image'];
        }
        $data = Plant::updateOrCreate(
            ['id' => $request['id']],
            $adminall
        );
        $data = Plant::all();
        return redirect('plants_crud');
    }
    public function plants_delete($id)
    {
        $data = Plant::where('id',$id)->delete();
        $data = Plant::all();
        return redirect('plants_crud');
    }
}
