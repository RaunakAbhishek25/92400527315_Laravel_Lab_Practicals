@extends('layouts.app')

@section('title', 'Edit ' . $garden->name . ' – GardenCare')

@section('content')
<div class="card-saas p-0">
    <!-- Header (Matching Mockup) -->
    <div class="card-saas-header">
        <div class="d-flex align-items-center gap-2">
            <div class="brand-leaf-icon" style="width: 34px; height: 34px; font-size: 1rem;">
                <i class="bi bi-pencil-square"></i>
            </div>
            <div>
                <h5 class="mb-0 fw-bold">Edit Garden</h5>
                <small class="text-muted">Update the garden details</small>
            </div>
        </div>
    </div>

    <!-- Form Body -->
    <div class="p-4">
        <form action="{{ route('gardens.update', $garden) }}" method="POST" enctype="multipart/form-data">
            @method('PUT')
            @include('gardens._form', ['buttonText' => 'Update Garden'])
        </form>
    </div>
</div>
@endsection
