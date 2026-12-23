@extends('layouts.app')

@section('title', 'All Cars')

@section('content')
    <h1 class="display-5 fw-semibold mb-4">Cars for sale</h1>

    @if ($cars->isEmpty())
        <div class="card text-center">
            <div class="card-body py-5">
                <p class="fs-5 text-secondary">No cars have been listed yet.</p>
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