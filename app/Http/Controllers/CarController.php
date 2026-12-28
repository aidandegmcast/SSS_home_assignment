<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Make;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use App\Services\PriceRating;

class CarController extends Controller
{
    public function index(Request $request, PriceRating $priceRating)
    {
        $query = Car::where('user_id', '!=', $this->currentUserId());
        
        $query->when($request->fuel, function ($q, $fuel) {
            $q->where('fuel_type', $fuel);
        });

        $query->when($request->transmission, function ($q, $transmission) {
            $q->where('transmission', $transmission);
        });

        $query->when($request->max_price, function ($q, $maxPrice) {
            $q->where('price', '<=', $maxPrice);
        });

        $query->when($request->make, function ($q, $make) {
            $q->whereHas('carModel', function ($q2) use ($make) {
                $q2->where('make_id', $make);
            });
        });

        $query->when($request->type, function ($q, $type) {
            $q->whereHas('carModel', function ($q2) use ($type) {
                $q2->where('type', $type);
            });
        });

        $sorts = [
            'newest'      => ['id', 'desc'],
            'price_asc'   => ['price', 'asc'],
            'price_desc'  => ['price', 'desc'],
            'year_desc'   => ['year', 'desc'],
            'mileage_asc' => ['mileage', 'asc'],
        ];

        [$column, $direction] = $sorts[$request->sort] ?? $sorts['newest'];
        $query->orderBy($column, $direction);

        $cars  = $query->with('carModel.make', 'carImages')->get();
        $allCars = Car::with('carModel')->get();
        $ratings = $priceRating->rateAll($cars, $allCars);

        $makes = Make::orderBy('name')->get();

        return view('cars.index', compact('cars', 'makes', 'ratings'));
    }

    // validation rules for creating/updating a car listing
    private function rules(Request $request)
    {
        return [
            'make_id'      => 'required|exists:makes,id',
            'car_model_id' => ['required', Rule::exists('car_models', 'id')->where('make_id', $request->make_id)],
            'year' => 'required|integer|between:1950,' . (date('Y') + 1),
            'price' => 'required|numeric|min:0',
            'mileage' => 'required|integer|min:0',
            'fuel_type' => 'required|in:Petrol,Diesel,Electric,Hybrid',
            'transmission' => 'required|in:Manual,Automatic',
            'description' => 'nullable|string|max:2000',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|max:2048',
        ];
    }

    public function create()
    {
        $makes = Make::with('carModels')->orderBy('name')->get();
        return view('cars.create', compact('makes'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate($this->rules($request));

        $validatedData['user_id'] = $this->currentUserId();
        $car = Car::create($validatedData);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('car_images', 'public');
                $car->carImages()->create(['path' => $path]);
            }
        }

        return redirect()->route('cars.show', $car->id)->with('success', 'Car listed successfully.');
    }

    public function show(PriceRating $priceRating, Car $car, ?string $slug = null)
    {
        if ($slug !== $car->getSlug()) {
            return redirect()->route('cars.show', [$car, $car->getSlug()], 301);
        }

        $isOwner = $car->user_id == $this->currentUserId();
        $rating = $priceRating->rate($car, Car::with('carModel')->get());

        return view('cars.show', compact('car', 'isOwner', 'rating'));
    }

    public function edit(Car $car)
    {
        abort_if($car->user_id != $this->currentUserId(), 403);

    $makes = Make::with('carModels')->orderBy('name')->get();

    return view('cars.edit', compact('car', 'makes'));
    }

    public function update(Request $request, Car $car)
    {
        abort_if($car->user_id != $this->currentUserId(), 403);

        $validatedData = $request->validate($this->rules($request) + [
            'remove_images'   => 'nullable|array',
            'remove_images.*' => 'integer',
        ]);

        $car->update($validatedData);

        // remove photos
        if ($request->filled('remove_images')) {
            $toRemove = $car->carImages()->whereIn('id', $request->remove_images)->get();

            foreach ($toRemove as $image) {
                Storage::disk('public')->delete($image->path);
                $image->delete();
            }
        }

        // add photos
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('car_images', 'public');
                $car->carImages()->create(['path' => $path]);
            }
        }

        return redirect()->route('cars.show', $car)->with('success', 'Listing updated.');
    }

    public function destroy(Car $car)
    {
        abort_if($car->user_id !== $this->currentUserId(), 403, 'Unauthorized action.');

        foreach ($car->carImages as $image) {
            Storage::disk('public')->delete($image->path);
        }

        $car->carImages()->delete();
        $car->delete();

        return redirect()->route('cars.index')->with('success', 'Listing deleted successfully.');
    }
}
