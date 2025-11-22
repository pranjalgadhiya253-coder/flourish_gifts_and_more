<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;

class CommentController extends Controller
{
    public function comment_store(Request $request)
    {
        $request->validate([
            'username' => ['required', 'regex:/^[a-zA-Z\s\-\'\.]+$/'],
            'useremail' => ['required','email','regex:/^(?=.*[a-zA-Z])(?=.*[\@\.\_\-]).+$/']
        ]);
        Comment::create($request->all());
        return redirect()->back();
    }

    public function showProductComments($product_id, $product_type)
    {
        $comments = Comment::where('product_id', $product_id)
                            ->where('product_type', $product_type)
                            ->get();

        return view('users.pages.comments', compact('comments'));
    }
}
