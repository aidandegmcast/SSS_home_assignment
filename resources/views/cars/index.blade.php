@extends('layouts.app')

@section('title', 'All Cars')

@section('content')
    <div class="page-header">
        <h1>Cars for sale</h1>

        @auth
            <a href="{{ route('cars.create') }}" class="btn">+ List a Car</a>
        @endauth
    </div>

    <!-- @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif -->

    @if ($cars->isEmpty())
        <div class="panel empty">
            <p>No cars have been listed yet.</p>
            <a href="{{ route('cars.create') }}" class="btn">List a car</a>
        </div>
    @else
        <div class="car-grid">
            @foreach ($cars as $car)
                @include('cars._card', ['car' => $car])
            @endforeach
        </div>
    @endif

    @if (method_exists($cars, 'links'))
        <div class="pagination">
            {{ $cars->links() }}
        </div>
    @endif
@endsection