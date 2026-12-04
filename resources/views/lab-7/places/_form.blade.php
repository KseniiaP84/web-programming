<div class="row">
    <div class="col-md-6">
        <x-form.input
            name="name"
            label="Назва закладу"
            :value="$place->name ?? ''"
            required
        />
    </div>

    <div class="col-md-6">
        <label for="category_id" class="form-label">Категорія</label>

        <select name="category_id" id="category_id"
                class="form-select @error('category_id') is-invalid @enderror"
                required>
            <option value="">Оберіть категорію</option>

            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(old('category_id', $place->category_id ?? '') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        @error('category_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <x-form.input
            name="city"
            label="Місто"
            :value="$place->city ?? ''"
            required
        />
    </div>

    <div class="col-md-6">
        <x-form.input
            name="address"
            label="Адреса"
            :value="$place->address ?? ''"
            required
        />
    </div>
</div>

<div class="mb-3">
    <label for="accessibility_description" class="form-label">
        Опис доступності
    </label>

    <textarea
        name="accessibility_description"
        id="accessibility_description"
        rows="4"
        class="form-control @error('accessibility_description') is-invalid @enderror"
        required
    >{{ old('accessibility_description', $place->accessibility_description ?? '') }}</textarea>

    @error('accessibility_description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Особливості доступності</label>

    @foreach ($features as $feature)
        <div class="form-check">
            <input
                type="checkbox"
                name="accessibility_feature_ids[]"
                value="{{ $feature->id }}"
                id="feature_{{ $feature->id }}"
                class="form-check-input"
                @checked(in_array(
                    $feature->id,
                    old(
                        'accessibility_feature_ids',
                        isset($place)
                            ? $place->accessibilityFeatures->pluck('id')->toArray()
                            : []
                    )
                ))
            >

            <label class="form-check-label" for="feature_{{ $feature->id }}">
                {{ $feature->name }}
            </label>
        </div>
    @endforeach

    @error('accessibility_feature_ids')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>

<button type="submit" class="btn btn-primary">
    {{ $buttonText }}
</button>

<a href="{{ route('lab7.places.index') }}" class="btn btn-outline-secondary">
    Скасувати
</a>
