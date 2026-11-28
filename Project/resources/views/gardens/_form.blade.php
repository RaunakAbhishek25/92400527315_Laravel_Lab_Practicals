@csrf

<div class="row g-4">
    <!-- Left Column (Matching Mockup) -->
    <div class="col-lg-6">
        <!-- Garden Name -->
        <div class="mb-3">
            <label for="name" class="form-label fw-semibold small mb-1">Garden Name <span class="text-danger">*</span></label>
            <input type="text"
                   class="form-control @error('name') is-invalid @enderror"
                   id="name"
                   name="name"
                   value="{{ old('name', $garden->name) }}"
                   placeholder="Enter garden name"
                   required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Location -->
        <div class="mb-3">
            <label for="location" class="form-label fw-semibold small mb-1">Location <span class="text-danger">*</span></label>
            <input type="text"
                   class="form-control @error('location') is-invalid @enderror"
                   id="location"
                   name="location"
                   value="{{ old('location', $garden->location) }}"
                   placeholder="Enter location"
                   required>
            @error('location')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Size (in acres) -->
        <div class="mb-3">
            <label for="size" class="form-label fw-semibold small mb-1">Size (in acres) <span class="text-danger">*</span></label>
            <input type="number"
                   step="0.01"
                   min="0.01"
                   max="99999"
                   class="form-control @error('size') is-invalid @enderror"
                   id="size"
                   name="size"
                   value="{{ old('size', $garden->size) }}"
                   placeholder="Enter size"
                   required>
            @error('size')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Garden Image -->
        <div class="mb-3">
            <label for="image" class="form-label fw-semibold small mb-1">Garden Image</label>
            @if($garden->image_url)
                <div class="mb-2">
                    <img src="{{ $garden->image_url }}" alt="{{ $garden->name }}" class="rounded border shadow-sm" style="width: 70px; height: 70px; object-fit: cover;">
                </div>
            @endif
            <input type="file"
                   class="form-control @error('image') is-invalid @enderror"
                   id="image"
                   name="image"
                   accept="image/*">
            <div class="form-text small text-muted">(Recommended size: 800x600px)</div>
            @error('image')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <!-- Right Column (Matching Mockup) -->
    <div class="col-lg-6">
        <!-- Description -->
        <div class="mb-3">
            <label for="description" class="form-label fw-semibold small mb-1">Description <span class="text-danger">*</span></label>
            <textarea class="form-control @error('description') is-invalid @enderror"
                      id="description"
                      name="description"
                      rows="7"
                      placeholder="Enter garden description...">{{ old('description', $garden->description) }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Status -->
        <div class="mb-3">
            <label for="status" class="form-label fw-semibold small mb-1">Status</label>
            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                <option value="active" {{ old('status', $garden->status ?? 'active') === 'active' ? 'selected' : '' }}>
                    Active
                </option>
                <option value="inactive" {{ old('status', $garden->status) === 'inactive' ? 'selected' : '' }}>
                    Inactive
                </option>
            </select>
            @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<!-- Form Bottom Buttons (Aligned right, matching mockup) -->
<div class="d-flex align-items-center justify-content-end gap-2 mt-4 pt-3 border-top">
    <a href="{{ isset($garden->id) ? route('gardens.show', $garden) : route('gardens.index') }}" class="btn btn-saas-outline px-4">
        Cancel
    </a>
    <button type="submit" class="btn btn-saas-green px-4">
        {{ $buttonText ?? 'Save Garden' }}
    </button>
</div>
