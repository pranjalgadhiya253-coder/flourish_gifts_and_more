<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Comment;

class BlogController extends Controller
{
    public function create()
    {
        $data = Blog::all();
        return view('users.pages.blogpage',compact('data'));
    }

    //blog detail page
    public function blogdetailpage_create($id)
    {
        $data = Blog::find($id);
        $comments = Comment::where('product_id', $id)
                       ->where('product_type', 'blog')
                       ->latest() 
                       ->take(3) 
                       ->get();
        return view('users.pages.blogdetailpage',compact('data','comments'));
    }

    //blog crud
    public function blog_crud()
    {
        $data = Blog::all();
        return view('admin.pages.blogs_crud',compact('data'));
    }
    public function blog_addnew_form()
    {
        return view('admin.pages.blogs_addnew_form');
    }
    public function blog_store(Request $request)
    {
        $request->validate([
            '*' => 'required',
            'author' => ['required', 'regex:/^[a-zA-Z\s\-\'\.]+$/'],
            'upload_date' => 'required|date',
            'day_name' => ['required', 'regex:/^[a-zA-Z\s\-\'\.]+$/']
    ]);

    $data = Blog::create($request->all());
    if($request->hasfile('image')){
        $file = $request->file('image');
        $extension = $file->getClientOriginalName();
        $filename = $extension;
        $file->move('images/blogs/',$filename);
        $data->image = $filename;
    }
    echo $data->save();
    return redirect('blog_addnew_form');
    }
    public function blog_edit($id)
    {
        $data = Blog::find($id);
        return view('admin.pages.blogs_edit_form',compact('data'));
    }
    public function blog_update(Request $request)
    {
        $request->validate([
            '*' => 'required',
            'author' => ['required', 'regex:/^[a-zA-Z\s\-\'\.]+$/'],
            'upload_date' => 'required|date',
            'day_name' => ['required', 'regex:/^[a-zA-Z\s\-\'\.]+$/']
        ]);

        $adminall = $request->all();
        if($request->hasfile('image')){
            $file = $request->file('image');
            $extension = $file->getClientOriginalName();
            $filename = $extension;
            $file->move('images/blogs/',$filename);
            $adminall['image'] = $filename;
        }
        else{
            $adminall['image'] = $request['current_image'];
        }
        $data = Blog::updateOrCreate(
            ['id' => $request['id']],
            $adminall
        );
        $data = Blog::all();
        return redirect('blog_crud');
    }
    public function blog_delete($id)
    {
        $data = Blog::where('id',$id)->delete();
        $data = Blog::all();
        return redirect('blog_crud');
    }
}
