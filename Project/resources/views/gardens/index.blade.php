@extends('layouts.app')

@section('title', 'All Gardens – GardenCare')

@section('content')
<div class="card-saas p-0 overflow-hidden">
    <!-- Top Action Header (Matching Mockup) -->
    <div class="card-saas-header">
        <div class="d-flex align-items-center gap-2">
            <div class="brand-leaf-icon" style="width: 32px; height: 32px; font-size: 0.95rem;">
                <i class="bi bi-flower2"></i>
            </div>
            <div>
                <h5 class="mb-0 fw-bold">All Gardens</h5>
                <small class="text-muted">Manage your garden records</small>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('gardens.create') }}" class="btn btn-saas-green">
                <i class="bi bi-plus-lg"></i> Add Garden
            </a>
        </div>
    </div>

    <!-- Search Filter Bar (Search & Pagination Feature) -->
    <div class="px-4 py-3 bg-light border-bottom">
        <form action="{{ route('gardens.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-9 col-lg-10">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text"
                           name="search"
                           value="{{ $search ?? '' }}"
                           class="form-control border-start-0"
                           placeholder="Search by garden name or location (e.g. Rosewood, Portland, Seattle)...">
                </div>
            </div>
            <div class="col-md-3 col-lg-2 d-flex gap-2">
                <button type="submit" class="btn btn-saas-green w-100 justify-content-center">
                    Search
                </button>
                @if(!empty($search))
                    <a href="{{ route('gardens.index') }}" class="btn btn-saas-outline" title="Reset Search">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>

        @if(!empty($search))
            <div class="mt-2 small text-muted d-flex align-items-center gap-2">
                <span>Filtered by: <strong>"{{ $search }}"</strong> ({{ $gardens->total() }} results found)</span>
                <a href="{{ route('gardens.index') }}" class="text-success text-decoration-none fw-semibold">Clear filter</a>
            </div>
        @endif
    </div>

    <!-- Gardens Table -->
    <div class="p-0">
        @if($gardens->count() > 0)
            <div class="table-responsive">
                <table class="table-saas align-middle">
                    <thead>
                        <tr>
                            <th style="width: 50px;" class="ps-4">#</th>
                            <th>Garden Name</th>
                            <th>Location</th>
                            <th>Size</th>
                            <th>Status</th>
                            <th class="text-center" style="width: 130px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($gardens as $index => $garden)
                            <tr>
                                <td class="ps-4 text-muted">
                                    {{ $gardens->firstItem() + $index }}
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <!-- Thumbnail Image / Fallback -->
                                        @if($garden->image_url)
                                            <img src="{{ $garden->image_url }}" alt="{{ $garden->name }}" class="table-garden-thumb shadow-sm">
                                        @else
                                            <div class="table-garden-thumb-placeholder">
                                                <i class="bi bi-tree"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <a href="{{ route('gardens.show', $garden) }}" class="fw-bold text-dark text-decoration-none">
                                                {{ $garden->name }}
                                            </a>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-secondary">{{ $garden->location }}</td>
                                <td>{{ number_format($garden->size, 1) }} acre</td>
                                <td>
                                    @if($garden->status === 'active')
                                        <span class="status-pill-active">Active</span>
                                    @else
                                        <span class="status-pill-inactive">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('gardens.show', $garden) }}" class="btn-action-icon btn-action-view" title="View Garden">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('gardens.edit', $garden) }}" class="btn-action-icon btn-action-edit" title="Edit Garden">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button"
                                                class="btn-action-icon btn-action-delete"
                                                title="Delete Garden"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deleteConfirmModal"
                                                data-action="{{ route('gardens.destroy', $garden) }}"
                                                data-garden-name="{{ $garden->name }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Footer: Pagination & Counter (Matching Mockup) -->
            <div class="p-3 px-4 border-top d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2">
                <span class="small text-muted">
                    Showing {{ $gardens->firstItem() }} to {{ $gardens->lastItem() }} of {{ $gardens->total() }} gardens
                </span>
                <div>
                    {{ $gardens->links() }}
                </div>
            </div>
        @else
            <div class="p-5 text-center text-muted">
                <i class="bi bi-flower2 text-muted" style="font-size: 3rem; opacity: 0.4;"></i>
                <h5 class="fw-bold text-dark mt-2">No Gardens Found</h5>
                <p class="small text-muted">No botanical garden records match your query.</p>
                <a href="{{ route('gardens.create') }}" class="btn btn-saas-green btn-sm mt-2">
                    <i class="bi bi-plus-lg"></i> Add New Garden
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
