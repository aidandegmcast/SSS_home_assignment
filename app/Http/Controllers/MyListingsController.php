<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Services\PriceRating;
use Illuminate\Http\Request;

class MyListingsController extends Controller
{
    public function index(PriceRating $priceRating)
    {
        $cars = Car::where('user_id', $this->currentUserId())->get();
        $ratings = $priceRating->rateAll($cars, Car::with('carModel')->get());

        return view('cars.my-listings', compact('cars', 'ratings'));
    }
}
