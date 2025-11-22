<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Register;

class CartController extends Controller
{	

    private function getCartItems()
    {
        $userId = session('user');
        
        if (!$userId) {
            return collect();
        }

        return Cart::where('user_id', $userId)->get();
    }

    public function cartPage()
{
    $cartItems = $this->getCartItems();

    $cartCount = $cartItems->pluck('product_id')->count();
    $cartQuantity = $cartItems->sum('quantity');

    $itemtotalPrice = $cartItems->sum(function($item) {
        return $item->product_price * $item->quantity;
    });

    $totalPrice = $itemtotalPrice + 3 /*platform Fee*/ + 40 /*Delivery Charges*/;

    $userId = session('user');

    session([
        'cartCount_' . $userId => $cartCount,
        'cartQuantity_' . $userId => $cartQuantity,
        'cartItems_' . $userId => $cartItems->toArray(), 
        'totalPrice_' . $userId => $totalPrice
    ]);

    return view('users.pages.cartpage', compact('cartItems', 'cartCount', 'totalPrice', 'itemtotalPrice'));
}



    // Add product to cart
    public function addToCart(Request $request)
    {
        $userId = session('user');
        
        if (!$userId) {
            return redirect('login_form')->withErrors('User not found');
        }

        Cart::create([
            'user_id' => $userId,
            'product_id' => $request->product_id,
            'product_image' => $request->product_image,
            'product_type' => $request->product_type,
            'product_name' => $request->product_name,
            'product_price' => $request->product_price,
            'brand_name' => $request->brand_name,
            'custom_name' => $request->custom_name,
        ]);

        $cartItems = $this->getCartItems();
        session(['cartCount' => $cartItems->sum('quantity')]);

        return redirect()->route('cart');
    }

    public function removeFromCart($id)
    {
        $userId = session('user');

        $cartItem = Cart::where('user_id', $userId)->where('id', $id)->first();

        if ($cartItem) {
            $cartItem->delete();
        }

        $cartItems = $this->getCartItems();
        session(['cartCount' => $cartItems->sum('quantity')]);

        return redirect()->route('cart');
    }


	// Increase quantity
	public function increaseQuantity($id)
	{
	    $userId = session('user');

	    $cartItem = Cart::where('user_id', $userId)->where('id', $id)->first();

	    if ($cartItem) {
	        $cartItem->quantity++;
	        $cartItem->save();
	    }

	    return redirect()->route('cart'); 
	}

	// Decrease quantity
	public function decreaseQuantity($id)
	{
	    $userId = session('user'); 

	    $cartItem = Cart::where('user_id', $userId)->where('id', $id)->first();

	    if ($cartItem && $cartItem->quantity > 1) {
	        $cartItem->quantity--;
	        $cartItem->save();
	    }

	    return redirect()->route('cart'); // Redirect to the cart page
	}
    public function userPhoneAddressUpdate(Request $request)
    {
        $data = [];

        if ($request->has('phone')) {
            $data['phone'] = $request->phone;
            $request->session()->put('userphone', $request->phone);
        }

        if ($request->has('address')) {
            $data['address'] = $request->address;
            $request->session()->put('useraddress', $request->address);
        }

        if (!empty($data)) {
            Register::where('id', $request->id)->update($data);
        }

        return back()->with('success', 'Details updated successfully!');
    }
}
