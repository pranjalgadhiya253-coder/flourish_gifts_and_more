<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Giftboxhampers;
use App\Models\Comment;

class GiftboxhampersController extends Controller
{
    public function giftboxhampers_create()
    {
        $data = Giftboxhampers::all();
        return view('users.pages.giftboxhamperspage',compact('data'));
    }
    public function giftboxhampers_details($id)
    {
        $data = Giftboxhampers::find($id);
        $comments = Comment::where('product_id', $id)
                       ->where('product_type', 'giftbox')
                       ->latest() 
                       ->take(3) 
                       ->get();
        return view('users.pages.giftboxhampersdetailpage',compact('data','comments'));
    }

    //Gift box hampers crud
    public function giftboxhampers_crud()
    {
        $data = Giftboxhampers::all();
        return view('admin.pages.giftboxhampers_crud',compact('data'));
    }
    public function giftboxhampers_addnew_form()
    {
        return view('admin.pages.giftboxhampers_addnew_form');
    }
    public function giftbox_store(Request $request)
    {
        $request->validate([
        '*' => 'required',
        'name' => ['required', 'regex:/^[a-zA-Z\s\-\'\.]+$/'],
        'pieces_in_stock' => 'required|numeric',
        'price' => 'required|numeric'
    ]);

    $data = Giftboxhampers::create($request->all());
    if($request->hasfile('image')){
        $file = $request->file('image');
        $extension = $file->getClientOriginalName();
        $filename = $extension;
        $file->move('images/giftboxhampers/',$filename);
        $data->image = $filename;
    }
    echo $data->save();
    return redirect('giftboxhampers_crud');
    }
    public function giftboxhampers_edit($id)
    {
        $data = Giftboxhampers::find($id);
        return view('admin.pages.giftboxhampers_edit_form',compact('data'));
    }
    public function giftboxhampers_update(Request $request)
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
            $file->move('images/giftboxhampers/',$filename);
            $adminall['image'] = $filename;
        }
        else{
            $adminall['image'] = $request['current_image'];
        }
        $data = Giftboxhampers::updateOrCreate(
            ['id' => $request['id']],
            $adminall
        );
        $data = Giftboxhampers::all();
        return redirect('giftboxhampers_crud');
    }
    public function giftboxhampers_delete($id)
    {
        $data = Giftboxhampers::where('id',$id)->delete();
        $data = Giftboxhampers::all();
        return redirect('giftboxhampers_crud');
    }
}
