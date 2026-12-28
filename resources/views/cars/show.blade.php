@extends('layouts.app')

@section('title', $car->carModel->make->name . ' ' . $car->carModel->name)

@section('content')
    <a href="{{ route('cars.index') }}" class="d-inline-block text-decoration-none mb-3">‹ All cars</a>

    <div class="row g-4">

        {{-- Left: photos (Bootstrap carousel) --}}
        <div class="col-lg-8">
            @if ($car->carImages->isNotEmpty())
                <div id="gallery" class="carousel slide carousel-fade">
                    <div class="carousel-inner rounded-4" style="view-transition-name: car-{{ $car->id }}">
                        @foreach ($car->carImages as $image)
                            <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                <div class="ratio ratio-4x3">
                                    <img src="{{ asset('storage/' . $image->path) }}" class="object-fit-cover"
                                         alt="{{ $car->carModel->make->name }} {{ $car->carModel->name }}, photo {{ $loop->iteration }}">
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if ($car->carImages->count() > 1)
                        <div class="carousel-indicators thumbs">
                            @foreach ($car->carImages as $image)
                                <button type="button" data-bs-target="#gallery" data-bs-slide-to="{{ $loop->index }}"
                                        class="{{ $loop->first ? 'active' : '' }}"
                                        @if ($loop->first) aria-current="true" @endif
                                        aria-label="Show photo {{ $loop->iteration }}">
                                    <img src="{{ asset('storage/' . $image->path) }}" alt="">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
            @else
                <div class="car-photo ratio ratio-4x3 rounded-4" style="view-transition-name: car-{{ $car->id }}">
                    <div class="d-flex align-items-center justify-content-center text-secondary">No photos</div>
                </div>
            @endif
        </div>

        {{-- Right: summary --}}
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <p class="text-secondary mb-0">{{ $car->carModel->make->name }}</p>
                        @include('cars._price-badge', ['rating' => $rating])
                    </div>
                    <h1 class="mb-1">{{ $car->carModel->name }}</h1>
                    <p class="fs-4 mb-4">€{{ number_format($car->price) }}</p>

                    <div class="d-flex justify-content-between border-top pt-3">
                        <span class="text-secondary">Seller</span>
                        <span class="text-end">
                            {{ $car->user->name }}
                            @if ($car->user->phone)
                                <a href="tel:{{ str_replace(' ', '', $car->user->phone) }}" class="text-decoration-none">{{ $car->user->phone }}</a>
                            @endif
                        </span>
                    </div>

                    @if ($isOwner)
                        <div class="d-flex gap-2 mt-4">
                            <a href="{{ route('cars.edit', $car) }}"
                               class="btn btn-outline-secondary rounded-pill px-3">Edit listing</a>

                            <form action="{{ route('cars.destroy', $car) }}" method="POST"
                                  onsubmit="return confirm('Delete this listing?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger rounded-pill px-3">Delete</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Below: details + description --}}
    <section class="card mt-4">
        <div class="card-body p-4">
            <h2 class="h4 mb-3">Details</h2>
            <dl class="row row-cols-2 row-cols-md-3 g-3 mb-0">
                <div class="col"><dt class="small fw-normal text-secondary">Make</dt><dd class="mb-0">{{ $car->carModel->make->name }}</dd></div>
                <div class="col"><dt class="small fw-normal text-secondary">Model</dt><dd class="mb-0">{{ $car->carModel->name }}</dd></div>
                <div class="col"><dt class="small fw-normal text-secondary">Year</dt><dd class="mb-0">{{ $car->year }}</dd></div>
                <div class="col"><dt class="small fw-normal text-secondary">Mileage</dt><dd class="mb-0">{{ number_format($car->mileage) }} km</dd></div>
                <div class="col"><dt class="small fw-normal text-secondary">Fuel</dt><dd class="mb-0">{{ $car->fuel_type }}</dd></div>
                <div class="col"><dt class="small fw-normal text-secondary">Transmission</dt><dd class="mb-0">{{ $car->transmission }}</dd></div>
            </dl>
        </div>
    </section>

    <section class="card mt-4">
        <div class="card-body p-4">
            <h2 class="h4 mb-3">Description</h2>
            <p class="mb-0" style="white-space: pre-line; max-width: 68ch">{{ $car->description }}</p>
        </div>
    </section>
@endsection