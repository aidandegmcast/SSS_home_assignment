<div class="card car-card">
    <div class="position-absolute top-0 end-0 m-2 z-2 pe-none">
        @include('cars._price-badge', ['rating' => $ratings[$car->id] ?? null])
    </div>

    <div class="car-photo ratio ratio-4x3" style="view-transition-name: car-{{ $car->id }}">
        @if ($car->carImages->isNotEmpty())
            <img src="{{ asset('storage/' . $car->carImages->first()->path) }}"
                 alt="{{ $car->carModel->make->name }} {{ $car->carModel->name }}">
        @else
            <div class="d-flex align-items-center justify-content-center text-secondary">No photo</div>
        @endif
    </div>

    <div class="card-body p-4">
        <h2 class="h5 mb-1">
            <a href="{{ route('cars.show', $car) }}" class="stretched-link text-reset text-decoration-none">
                {{ $car->carModel->make->name }} {{ $car->carModel->name }}
            </a>
        </h2>

        <p class="fs-5 mb-2">€{{ number_format($car->price) }}</p>

        <ul class="list-inline small text-secondary mb-0">
            <li class="list-inline-item">{{ $car->year }}</li>
            <li class="list-inline-item">{{ number_format($car->mileage) }} km</li>
            <li class="list-inline-item">{{ $car->fuel_type }}</li>
            <li class="list-inline-item">{{ $car->transmission }}</li>
        </ul>
    </div>
</div>