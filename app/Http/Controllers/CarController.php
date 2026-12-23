<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Make;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index()
    {
        $cars = Car::where('user_id', '!=', $this->currentUserId())->get();
        return view('cars.index', compact('cars'));
    }

    public function create()
    {

        return view('cars.create');
    }

    public function store(Request $request)
    {
        // Validate and store the car data
    }

    public function show(Car $car)
    {
        $isOwner = $car->user_id == 1;
        return view('cars.show', compact('car', 'isOwner'));
    }

    public function edit($id)
    {
        // Edit a specific car
    }

    public function update(Request $request, $id)
    {
        // Validate and update the car data
    }

    public function destroy($id)
    {
        // Delete a specific car
    }
}
