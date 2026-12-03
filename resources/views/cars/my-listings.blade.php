@extends('layouts.app')

@section('content')
<div class="car-show">

    <div class="page-header">
        <h1>My listings ({{ $cars->count() }})</h1>
        <a href="{{ route('cars.create') }}" class="btn btn-outline">+ List a car</a>
    </div>

    @if ($cars->isEmpty())
        <div class="panel empty">
            <p>You haven't listed any cars yet.</p>
            <a href="{{ route('cars.create') }}" class="btn btn-outline">List your first car</a>
        </div>
    @else
        <div class="car-grid">
            @foreach ($cars as $car)
                <div>
                    @include('cars._card')

                    <div class="owner-actions">
                        <a href="{{ route('cars.edit', $car) }}" class="btn btn-outline">Edit</a>

                        <form action="{{ route('cars.destroy', $car) }}" method="POST"
                              onsubmit="return confirm('Delete this listing?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>
@endsection