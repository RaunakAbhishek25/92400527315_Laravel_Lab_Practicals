@extends('layouts.app')

@section('title', $garden->name . ' Details – GardenCare')

@section('content')
<div class="card-saas p-0">
    <!-- Header (Matching Mockup) -->
    <div class="card-saas-header">
        <div class="d-flex align-items-center gap-2">
            <div class="brand-leaf-icon" style="width: 34px; height: 34px; font-size: 1rem;">
                <i class="bi bi-eye"></i>
            </div>
            <div>
                <h5 class="mb-0 fw-bold">Garden Details</h5>
                <small class="text-muted">Complete information about the garden</small>
            </div>
        </div>
    </div>

    <!-- Body (Matching Mockup) -->
    <div class="p-4 p-md-5">
        <div class="row g-4 align-items-center">
            <!-- Left Column: Garden Photo -->
            <div class="col-lg-5">
                <div class="rounded-3 overflow-hidden shadow-sm border" style="height: 290px; background: #eaf5ed;">
                    @if($garden->image_url)
                        <img src="{{ $garden->image_url }}" alt="{{ $garden->name }}" class="w-100 h-100" style="object-fit: cover;">
                    @else
                        <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-white" style="background: linear-gradient(135deg, #18442a 0%, #2e7d4c 100%);">
                            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" class="mb-2">
                                <path d="M12 2a10 10 0 0 1 10 10c0 5.5-4.5 10-10 10S2 17.5 2 12A10 10 0 0 1 12 2Z"/>
                                <path d="M12 6c-3.3 0-6 2.7-6 6 0 2.2 1.2 4.1 3 5.2"/>
                                <path d="M12 6c3.3 0 6 2.7 6 6 0 2.2-1.2 4.1-3 5.2"/>
                                <path d="M12 6v14"/>
                            </svg>
                            <span class="small fw-semibold text-white-50">BOTANICAL CARE</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right Column: Specs & Description -->
            <div class="col-lg-7">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <h3 class="fw-bold mb-0 text-dark">{{ $garden->name }}</h3>
                    @if($garden->status === 'active')
                        <span class="status-pill-active">Active</span>
                    @else
                        <span class="status-pill-inactive">Inactive</span>
                    @endif
                </div>

                <div class="d-flex flex-column gap-2 mb-4 text-secondary" style="font-size: 0.95rem;">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-geo-alt text-success"></i>
                        <span><strong>Location :</strong> {{ $garden->location }}</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-bounding-box text-success"></i>
                        <span><strong>Size :</strong> {{ number_format($garden->size, 1) }} acre</span>
                    </div>
                    <div class="d-flex align-items-start gap-2">
                        <i class="bi bi-card-text text-success mt-1"></i>
                        <span><strong>Description :</strong> {{ $garden->description ?? 'No description entered.' }}</span>
                    </div>
                </div>

                <!-- Timestamps -->
                <div class="d-flex flex-wrap gap-4 pt-3 border-top text-muted small">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-calendar-check text-success"></i>
                        <div>
                            <div class="fw-semibold text-dark">Created At</div>
                            <div>{{ $garden->created_at->format('M d, Y') }}</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-calendar-event text-success"></i>
                        <div>
                            <div class="fw-semibold text-dark">Last Updated</div>
                            <div>{{ $garden->updated_at->format('M d, Y') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Action Bar (Matching Mockup) -->
        <div class="d-flex align-items-center justify-content-between mt-5 pt-3 border-top">
            <a href="{{ route('gardens.index') }}" class="btn btn-saas-outline px-3">
                <i class="bi bi-arrow-left me-1"></i> Back to List
            </a>

            <div class="d-flex gap-2">
                <a href="{{ route('gardens.edit', $garden) }}" class="btn btn-saas-green px-4">
                    <i class="bi bi-pencil me-1"></i> Edit
                </a>
                <button type="button"
                        class="btn btn-danger px-4"
                        data-bs-toggle="modal"
                        data-bs-target="#deleteConfirmModal"
                        data-action="{{ route('gardens.destroy', $garden) }}"
                        data-garden-name="{{ $garden->name }}">
                    <i class="bi bi-trash me-1"></i> Delete
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
