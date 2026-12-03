<div class="car-card">
    <a href="{{ route('cars.show', $car) }}">
        @if ($car->carImages->isNotEmpty())
            <img src="{{ asset('storage/' . $car->carImages->first()->path) }}"
                 alt="{{ $car->carModel->make->name }} {{ $car->carModel->name }}">
        @else
            <div class="no-photo">No photo</div>
        @endif

        <h3>{{ $car->carModel->make->name }} {{ $car->carModel->name }}</h3>
    </a>

    <p class="price">€{{ number_format($car->price) }}</p>
    <p>{{ $car->year }} · {{ number_format($car->mileage) }} km · {{ $car->fuel_type }} · {{ $car->transmission }}</p>
</div>