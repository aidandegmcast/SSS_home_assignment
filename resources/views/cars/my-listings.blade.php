<div>
    <h1>MY LISTINGS</h1>

    <a href="{{ route('cars.index') }}">INDEX</a>
    <a href="{{ route('cars.create') }}">CREATE</a>
    <a href="{{ route('cars.show', $car) }}">SHOW</a>
    <a href="{{ route('cars.edit', $car) }}">EDIT</a>
    <a href="{{ route('my-listings.index') }}">MY LISTINGS</a>
</div>
