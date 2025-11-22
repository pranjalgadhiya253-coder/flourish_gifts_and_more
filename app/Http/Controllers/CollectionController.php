<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CollectionController extends Controller
{
    // collection page

    public function collection_create()
    {
        return view('users.pages.collectionpage');
    }
}
