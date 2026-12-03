@extends('layouts.app')

@section('title', 'All Cars')

@section('content')
    <div class="page-header">
        <h1>Cars for Sale</h1>

        @auth
            <a href="{{ route('cars.create') }}" class="btn">+ List a Car</a>
        @endauth
    </div>

    <!-- @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif -->

    <div class="car-grid">
        @forelse ($cars as $car)
            @include('cars._card', ['car' => $car])
        @empty
            <p>No cars have been listed yet.</p>
        @endforelse
    </div>

    {{-- Only shows if the controller uses ->paginate() --}}
    @if (method_exists($cars, 'links'))
        <div class="pagination">
            {{ $cars->links() }}
        </div>
    @endif
@endsection
