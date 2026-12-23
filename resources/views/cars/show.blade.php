@extends('layouts.app')

@section('title', $car->carModel->make->name . ' ' . $car->carModel->name)

@section('content')
<div class="car-show">

    <a href="{{ route('cars.index') }}" class="back-link"><span aria-hidden="true">‹</span> All cars</a>

    <div class="car-show-top">

        {{-- Left: photos --}}
        <div class="gallery">
            @if ($car->carImages->isNotEmpty())
                <img id="main-photo" class="main-photo" style="view-transition-name: car-{{ $car->id }}"
                     src="{{ asset('storage/' . $car->carImages->first()->path) }}"
                     alt="{{ $car->carModel->make->name }} {{ $car->carModel->name }}">

                @if ($car->carImages->count() > 1)
                    <div class="thumbs">
                        @foreach ($car->carImages as $image)
                            <button type="button" aria-label="Show photo {{ $loop->iteration }}"
                                    aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                                <img src="{{ asset('storage/' . $image->path) }}" alt="">
                            </button>
                        @endforeach
                    </div>
                @endif
            @else
                <div class="main-photo no-photo" style="view-transition-name: car-{{ $car->id }}">No photos</div>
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

<script>
    // Gallery: fade the main photo out, swap it, fade it back in
    const mainPhoto = document.getElementById('main-photo');
    const thumbs = document.querySelectorAll('.thumbs button');
    let swapTimer;

    thumbs.forEach(thumb => thumb.addEventListener('click', () => {
        thumbs.forEach(t => t.setAttribute('aria-pressed', t === thumb));
        mainPhoto.classList.add('is-changing');

        clearTimeout(swapTimer);
        swapTimer = setTimeout(async () => {
            mainPhoto.src = thumb.querySelector('img').src;
            await mainPhoto.decode().catch(() => {});
            mainPhoto.classList.remove('is-changing');
        }, 200);
    }));
</script>
@endsection