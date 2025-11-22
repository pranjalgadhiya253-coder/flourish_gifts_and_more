<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Popularproduct;

class HomeController extends Controller
{
    public function create()
    {
        $data = Blog::all();
        $data = Blog::latest()->take(3)->get();
        $popular_products = Popularproduct::all();
        return view('users.pages.homepage',compact('data','popular_products'));
    }
    
}
