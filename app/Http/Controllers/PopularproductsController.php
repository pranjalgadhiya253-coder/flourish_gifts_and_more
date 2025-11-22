<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Popularproduct;

class PopularproductsController extends Controller
{
    public function popularproduct_crud()
    {
        $data = Popularproduct::all();
        return view('admin.pages.popularproducts_crud',compact('data'));
    }
    public function addToPopularProducts(Request $request)
    {
        $request->validate([
        '*' => 'required',
    ]);

    Popularproduct::create([
        'p_id' => $request->p_id,
        'p_image' => $request->p_image,
        'p_type' => $request->p_type,
        'p_name' => $request->p_name,
        'p_price' => $request->p_price
    ]);
    return redirect()->back();
    }
    public function popularproduct_delete($id)
    {
        $data = Popularproduct::where('id',$id)->delete();
        $data = Popularproduct::all();
        return redirect('popularproduct_crud');
    }
}
