@extends('layouts.app')

@section('content')
<div class="car-show">

    <a href="{{ route('cars.index') }}" class="back-link">← Back to all cars</a>

    <div class="car-show-top">

        {{-- Left: photos --}}
        <div class="gallery">
            @if ($car->carImages->isNotEmpty())
                <img id="main-photo" class="main-photo"
                     src="{{ asset('storage/' . $car->carImages->first()->path) }}"
                     alt="{{ $car->carModel->make->name }} {{ $car->carModel->name }}">

                @if ($car->carImages->count() > 1)
                    <div class="thumbs">
                        @foreach ($car->carImages as $image)
                            <img src="{{ asset('storage/' . $image->path) }}" alt="Thumbnail"
                                 onclick="document.getElementById('main-photo').src = this.src">
                        @endforeach
                    </div>
                @endif
            @else
                <div class="main-photo no-photo">No photos</div>
            @endif
        </div>

        {{-- Right: summary panel --}}
        <aside class="info-panel">
            <p class="make">{{ $car->carModel->make->name }}</p>
            <h1>{{ $car->carModel->name }}</h1>
            <p class="show-price">€{{ number_format($car->price) }}</p>

            <div class="chips">
                <span>{{ $car->year }}</span>
                <span>{{ number_format($car->mileage) }} km</span>
                <span>{{ $car->fuel_type }}</span>
                <span>{{ $car->transmission }}</span>
            </div>

            <div class="seller">
                <span class="label">Seller</span>
                <span>{{ $car->user->name }}</span>
            </div>

            @if ($isOwner)
                <div class="owner-actions">
                    <a href="{{ route('cars.edit', $car) }}" class="btn btn-outline">Edit listing</a>

                    <form action="{{ route('cars.destroy', $car) }}" method="POST"
                          onsubmit="return confirm('Delete this listing?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            @endif
            
        </aside>
    </div>

    {{-- Below: details + description --}}
    <section class="panel">
        <h2>Details</h2>
        <dl class="specs">
            <div><dt>Make</dt><dd>{{ $car->carModel->make->name }}</dd></div>
            <div><dt>Model</dt><dd>{{ $car->carModel->name }}</dd></div>
            <div><dt>Year</dt><dd>{{ $car->year }}</dd></div>
            <div><dt>Mileage</dt><dd>{{ number_format($car->mileage) }} km</dd></div>
            <div><dt>Fuel</dt><dd>{{ $car->fuel_type }}</dd></div>
            <div><dt>Transmission</dt><dd>{{ $car->transmission }}</dd></div>
        </dl>
    </section>

    <section class="panel">
        <h2>Description</h2>
        <p class="description">{{ $car->description }}</p>
    </section>

</div>
@endsection