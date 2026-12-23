@extends('layouts.app')

@section('title', 'List a car')

@section('content')
    <a href="{{ route('cars.index') }}" class="d-inline-block text-decoration-none mb-3">‹ All cars</a>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h1 class="display-5 fw-semibold mb-4">List a car</h1>

            <div class="card">
                <div class="card-body p-4">
                    <form action="{{ route('cars.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        @include('cars._form')

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary rounded-pill px-4">List car</button>
                            <a href="{{ route('cars.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection