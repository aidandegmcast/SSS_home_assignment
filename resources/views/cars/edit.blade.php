@extends('layouts.app')

@section('title', 'Edit listing')

@section('content')
    <a href="{{ route('cars.show', $car) }}" class="d-inline-block text-decoration-none mb-3">‹ Back to listing</a>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h1 class="display-5 fw-semibold mb-4">Edit listing</h1>

            <div class="card">
                <div class="card-body p-4">
                    <form action="{{ route('cars.update', $car) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        @include('cars._form')

                        {{-- Existing photos, each with a "Remove" tick box --}}
                        @if ($car->carImages->isNotEmpty())
                            <div class="mt-4">
                                <label class="form-label">Current photos</label>
                                <div class="row row-cols-3 row-cols-md-5 g-2">
                                    @foreach ($car->carImages as $image)
                                        <div class="col">
                                            <label class="d-block">
                                                <div class="ratio ratio-4x3 mb-1">
                                                    <img src="{{ asset('storage/' . $image->path) }}"
                                                         class="object-fit-cover rounded" alt="Photo {{ $loop->iteration }}">
                                                </div>
                                                <span class="form-check small">
                                                    <input type="checkbox" name="remove_images[]" value="{{ $image->id }}"
                                                           class="form-check-input"
                                                           @checked(in_array($image->id, old('remove_images', [])))>
                                                    <span class="form-check-label">Remove</span>
                                                </span>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary rounded-pill px-4">Save changes</button>
                            <a href="{{ route('cars.show', $car) }}" class="btn btn-outline-secondary rounded-pill px-4">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection