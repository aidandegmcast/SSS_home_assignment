@extends('layouts.app')

@section('title', 'All Cars')

@section('content')
    <h1 class="display-5 fw-semibold mb-4">Cars for sale</h1>

    @php
        $activeFilters = collect(request()->only(['make', 'type', 'fuel', 'transmission', 'max_price']))->filter()->count();
        $isOpen = $activeFilters > 0 || request()->filled('sort');
    @endphp

    <div class="card mb-4">
        <button class="btn d-flex justify-content-between align-items-center w-100 p-3 text-start border-0"
                type="button" data-bs-toggle="collapse" data-bs-target="#filters"
                aria-expanded="{{ $isOpen ? 'true' : 'false' }}" aria-controls="filters">
            <span class="fw-semibold">
                Filter &amp; sort
                @if ($activeFilters)
                    <span class="badge rounded-pill text-bg-primary ms-1">{{ $activeFilters }}</span>
                @endif
            </span>
            <span class="filter-chevron" aria-hidden="true">▾</span>
        </button>

        <div id="filters" class="collapse {{ $isOpen ? 'show' : '' }}">
            <form action="{{ route('cars.index') }}" method="GET" class="border-top p-3">
                <div class="card-body p-3">
                    <div class="row g-2 align-items-end">

                        <div class="col-md-3">
                            <label for="make" class="form-label small text-secondary mb-1">Make</label>
                            <select name="make" id="make" class="form-select">
                                <option value="">Any make</option>
                                @foreach ($makes as $make)
                                    <option value="{{ $make->id }}" @selected(request('make') == $make->id)>{{ $make->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-6 col-md-4 col-lg-2">
                            <label for="type" class="form-label small text-secondary mb-1">Type</label>
                            <select name="type" id="type" class="form-select">
                                <option value="">Any type</option>
                                @foreach (\App\Models\CarModel::TYPES as $value => $label)
                                    <option value="{{ $value }}" @selected(request('type') == $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label for="fuel" class="form-label small text-secondary mb-1">Fuel</label>
                            <select name="fuel" id="fuel" class="form-select">
                                <option value="">Any</option>
                                @foreach (['Petrol', 'Diesel', 'Hybrid', 'Electric'] as $fuel)
                                    <option value="{{ $fuel }}" @selected(request('fuel') == $fuel)>{{ $fuel }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label for="transmission" class="form-label small text-secondary mb-1">Gearbox</label>
                            <select name="transmission" id="transmission" class="form-select">
                                <option value="">Any</option>
                                @foreach (['Manual', 'Automatic'] as $t)
                                    <option value="{{ $t }}" @selected(request('transmission') == $t)>{{ $t }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label for="max_price" class="form-label small text-secondary mb-1">Max price</label>
                            <div class="input-group">
                                <span class="input-group-text">€</span>
                                <input type="number" name="max_price" id="max_price" min="0" step="500"
                                    value="{{ request('max_price') }}" class="form-control">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <label for="sort" class="form-label small text-secondary mb-1">Sort by</label>
                            <select name="sort" id="sort" class="form-select">
                                <option value="newest"     @selected(request('sort', 'newest') == 'newest')>Newest first</option>
                                <option value="price_asc"  @selected(request('sort') == 'price_asc')>Price: low to high</option>
                                <option value="price_desc" @selected(request('sort') == 'price_desc')>Price: high to low</option>
                                <option value="year_desc"  @selected(request('sort') == 'year_desc')>Year: newest</option>
                                <option value="mileage_asc" @selected(request('sort') == 'mileage_asc')>Lowest mileage</option>
                            </select>
                        </div>

                        <div class="col-12 d-flex gap-2 justify-content-end">
                            <a href="{{ route('cars.index') }}" class="btn btn-outline-secondary rounded-pill px-3">Reset</a>
                            <button type="submit" class="btn btn-primary rounded-pill px-4">Apply</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if ($cars->isEmpty())
        <div class="card text-center">
            <div class="card-body py-5">
                <p class="fs-5 text-secondary">
                    {{ request()->query() ? 'No cars match your filters.' : 'No cars have been listed yet.' }}
                </p>
                <a href="{{ route('cars.create') }}" class="btn btn-primary rounded-pill px-4">List a car</a>
            </div>
        </div>
    @else
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
            @foreach ($cars as $car)
                <div class="col">
                    @include('cars._card', ['car' => $car])
                </div>
            @endforeach
        </div>
    @endif

    {{-- Only shows if the controller uses ->paginate() --}}
    @if (method_exists($cars, 'links'))
        <div class="mt-5">
            {{ $cars->links('pagination::bootstrap-5') }}
        </div>
    @endif
@endsection