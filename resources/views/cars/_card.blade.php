<a href="{{ route('cars.show', $car) }}" class="car-card">
    <div class="card-photo" style="view-transition-name: car-{{ $car->id }}">
        @if ($car->carImages->isNotEmpty())
            <img src="{{ asset('storage/' . $car->carImages->first()->path) }}"
                 alt="{{ $car->carModel->make->name }} {{ $car->carModel->name }}">
        @else
            <div class="no-photo" style="height: 100%">No photo</div>
        @endif
    </div>

    <div class="card-body">
        <div class="card-title">
            <h3>{{ $car->carModel->make->name }} {{ $car->carModel->name }}</h3>
            <span class="price">€{{ number_format($car->price) }}</span>
        </div>

        <ul class="card-specs">
            <li>{{ $car->year }}</li>
            <li>{{ number_format($car->mileage) }} km</li>
            <li>{{ $car->fuel_type }}</li>
            <li>{{ $car->transmission }}</li>
        </ul>
    </div>
</a>