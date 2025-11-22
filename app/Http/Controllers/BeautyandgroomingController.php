<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Beautyandgrooming;
use App\Models\Comment;

class BeautyandgroomingController extends Controller
{
    public function beautyandgrooming_create()
    {
        $data = Beautyandgrooming::all();
        return view('users.pages.beautyandgroomingpage',compact('data'));
    }
    public function beautyandgrooming_details($id)
    {
        $data = Beautyandgrooming::find($id);
        $comments = Comment::where('product_id', $id)
                       ->where('product_type', 'beauty')
                       ->latest() 
                       ->take(3) 
                       ->get();
        return view('users.pages.beautyandgroomingdetailspage',compact('data','comments'));
    }
    public function search(Request $request)
    {
        $query = $request->input('query');
        $data = Beautyandgrooming::where('name', 'LIKE', "%$query%")
                                ->orWhere('tags', 'LIKE', "%$query%")
                                ->get();                       

        return view('users.pages.beautyandgroomingpage', compact('data'));
    }

    //Beauty and grooming crud
    public function beautyandgrooming_crud()
    {
        $data = Beautyandgrooming::all();
        return view('admin.pages.beautyandgrooming_crud',compact('data'));
    }
    public function beautyandgrooming_addnew_form()
    {
        return view('admin.pages.beautyandgrooming_addnew_form');
    }
    public function beauty_store(Request $request)
    {
        $request->validate([
        '*' => 'required',
        'name' => ['required', 'regex:/^[a-zA-Z\s\-\'\.]+$/'],
        'pieces_in_stock' => 'required|numeric',
        'price' => 'required|numeric'
    ]);

    $data = Beautyandgrooming::create($request->all());
    if($request->hasfile('image')){
        $file = $request->file('image');
        $extension = $file->getClientOriginalName();
        $filename = $extension;
        $file->move('images/beautyandgrooming/',$filename);
        $data->image = $filename;
    }
    echo $data->save();
    return redirect('beautyandgrooming_crud');
    }
    public function beautyandgrooming_edit($id)
    {
        $data = Beautyandgrooming::find($id);
        return view('admin.pages.beautyandgrooming_edit_form',compact('data'));
    }
    public function beautyandgrooming_update(Request $request)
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
            $file->move('images/beautyandgrooming/',$filename);
            $adminall['image'] = $filename;
        }
        else{
            $adminall['image'] = $request['current_image'];
        }
        $data = Beautyandgrooming::updateOrCreate(
            ['id' => $request['id']],
            $adminall
        );
        $data = Beautyandgrooming::all();
        return redirect('beautyandgrooming_crud');
    }
    public function beautyandgrooming_delete($id)
    {
        $data = Beautyandgrooming::where('id',$id)->delete();
        $data = Beautyandgrooming::all();
        return redirect('beautyandgrooming_crud');
    }
}
