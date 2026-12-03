<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MyListingsController extends Controller
{
    public function index()
    {
        return view('my-listings.index');
    }
}
