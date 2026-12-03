<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class MyListingsController extends Controller
{
    public function index()
    {
        $cars = Car::where('user_id', $this->currentUserId())->get();
        return view('cars.my-listings', compact('cars'));
    }
}
