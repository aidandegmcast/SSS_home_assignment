@php
    $fuelTypes     = ['Petrol', 'Diesel', 'Hybrid', 'Electric'];
    $transmissions = ['Manual', 'Automatic'];

    // { make_id: [ {id, name}, ... ] } — used by the script below to fill the model dropdown
    $modelsByMake = $makes->mapWithKeys(fn ($make) => [
        $make->id => $make->carModels->map(fn ($m) => ['id' => $m->id, 'name' => $m->name])->values(),
    ]);

    $selectedMake  = old('make_id', $car->carModel->make_id ?? '');
    $selectedModel = old('car_model_id', $car->car_model_id ?? '');
@endphp

<div class="row g-3">

    {{-- Make --}}
    <div class="col-md-6">
        <label for="make_id" class="form-label">Make</label>
        <select name="make_id" id="make_id" class="form-select @error('make_id') is-invalid @enderror" required>
            <option value="">Choose a make…</option>
            @foreach ($makes as $make)
                <option value="{{ $make->id }}" @selected($selectedMake == $make->id)>{{ $make->name }}</option>
            @endforeach
        </select>
        @error('make_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    {{-- Model --}}
    <div class="col-md-6">
        <label for="car_model_id" class="form-label">Model</label>
        <select name="car_model_id" id="car_model_id" class="form-select @error('car_model_id') is-invalid @enderror" required>
            <option value="">Choose a make first</option>
        </select>
        @error('car_model_id') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
    </div>

    {{-- Year --}}
    <div class="col-md-6">
        <label for="year" class="form-label">Year</label>
        <select name="year" id="year" class="form-select @error('year') is-invalid @enderror" required>
            <option value="">Choose a year…</option>
            @for ($y = date('Y'); $y >= 1980; $y--)
                <option value="{{ $y }}" @selected(old('year', $car->year ?? '') == $y)>{{ $y }}</option>
            @endfor
        </select>
        @error('year') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    {{-- Mileage --}}
    <div class="col-md-6">
        <label for="mileage" class="form-label">Mileage</label>
        <div class="input-group has-validation">
            <input type="number" name="mileage" id="mileage" min="0" max="2000000" step="1" required
                   value="{{ old('mileage', $car->mileage ?? '') }}"
                   class="form-control @error('mileage') is-invalid @enderror">
            <span class="input-group-text">km</span>
            @error('mileage') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    {{-- Fuel --}}
    <div class="col-md-6">
        <label for="fuel_type" class="form-label">Fuel</label>
        <select name="fuel_type" id="fuel_type" class="form-select @error('fuel_type') is-invalid @enderror" required>
            <option value="">Choose…</option>
            @foreach ($fuelTypes as $fuel)
                <option value="{{ $fuel }}" @selected(old('fuel_type', $car->fuel_type ?? '') == $fuel)>{{ $fuel }}</option>
            @endforeach
        </select>
        @error('fuel_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    {{-- Transmission --}}
    <div class="col-md-6">
        <label for="transmission" class="form-label">Transmission</label>
        <select name="transmission" id="transmission" class="form-select @error('transmission') is-invalid @enderror" required>
            <option value="">Choose…</option>
            @foreach ($transmissions as $t)
                <option value="{{ $t }}" @selected(old('transmission', $car->transmission ?? '') == $t)>{{ $t }}</option>
            @endforeach
        </select>
        @error('transmission') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    {{-- Price --}}
    <div class="col-md-6">
        <label for="price" class="form-label">Price</label>
        <div class="input-group has-validation">
            <span class="input-group-text">€</span>
            <input type="number" name="price" id="price" min="0" max="10000000" step="1" required
                   value="{{ old('price', $car->price ?? '') }}"
                   class="form-control @error('price') is-invalid @enderror">
            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    {{-- Description --}}
    <div class="col-12">
        <label for="description" class="form-label">Description</label>
        <textarea name="description" id="description" rows="5" maxlength="2000"
                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $car->description ?? '') }}</textarea>
        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    {{-- Photos --}}
    <div class="col-12">
        <label for="images" class="form-label">Photos</label>
        <input type="file" name="images[]" id="images" multiple accept="image/*"
               class="form-control @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror">
        <div class="form-text">Up to 5 photos, 2 MB each. The first one is shown on the card.</div>
        @error('images') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @error('images.*') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<script>
    (function () {
        const modelsByMake  = @json($modelsByMake);
        const makeSelect    = document.getElementById('make_id');
        const modelSelect   = document.getElementById('car_model_id');
        let selectedModel   = @json((string) $selectedModel);

        function fillModels() {
            const models = modelsByMake[makeSelect.value] || [];

            modelSelect.innerHTML = '';
            modelSelect.add(new Option(makeSelect.value ? 'Choose a model…' : 'Choose a make first', ''));

            models.forEach(function (m) {
                const option = new Option(m.name, m.id);
                option.selected = String(m.id) === selectedModel;
                modelSelect.add(option);
            });

            modelSelect.disabled = models.length === 0;
        }

        makeSelect.addEventListener('change', function () {
            selectedModel = '';   // a new make means the old model no longer applies
            fillModels();
        });

        fillModels();             // run once on page load (keeps old() values after a validation error)
    })();

    document.getElementById('images').addEventListener('change', function () {
        const files = Array.from(this.files);
        let message = '';

        if (files.length > 5) {
            message = 'You can upload up to 5 photos.';
        } else if (files.some(file => file.size > 2 * 1024 * 1024)) {
            message = 'Each photo must be 2 MB or smaller.';
        }

        this.setCustomValidity(message);
        this.reportValidity();   
    });
</script>