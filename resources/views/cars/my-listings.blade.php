@extends('layouts.app')

@section('title', 'My listings')

@section('content')
    <h1 class="display-5 fw-semibold mb-4">
        My listings <span class="text-secondary fw-normal">{{ $cars->count() }}</span>
    </h1>

    @if ($cars->isEmpty())
        <div class="card text-center">
            <div class="card-body py-5">
                <p class="fs-5 text-secondary">You haven't listed any cars yet.</p>
                <a href="{{ route('cars.create') }}" class="btn btn-primary rounded-pill px-4">List your first car</a>
            </div>
        </div>
    @else
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
            @foreach ($cars as $car)
                <div class="col">
                    @include('cars._card', ['car' => $car])

                    <div class="d-flex gap-2 mt-3">
                        <a href="{{ route('cars.edit', $car) }}"
                           class="btn btn-outline-secondary btn-sm rounded-pill px-3">Edit</a>

                        <form action="{{ route('cars.destroy', $car) }}" method="POST"
                              onsubmit="return confirm('Delete this listing?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">Delete</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection