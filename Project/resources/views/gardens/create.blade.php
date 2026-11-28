@extends('layouts.app')

@section('title', 'Add New Garden – GardenCare')

@section('content')
<style>
    /* ==========================================================================
       Add New Garden Mockup Pixel-Perfect Styles (Matching media_1792168549295_e6383bee)
       ========================================================================== */
    .garden-create-container {
        max-width: 100%;
        margin: 0 auto;
    }

    /* 1. Header Banner */
    .garden-create-banner {
        background: linear-gradient(90deg, #e4f2e9 0%, #edf7f1 45%, #e6f3ec 100%);
        border-radius: 14px;
        border: 1px solid #dcebe1;
        padding: 0.85rem 1.5rem;
        position: relative;
        overflow: hidden;
        margin-bottom: 1.15rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-height: 86px;
    }

    .banner-corner-foliage {
        position: absolute;
        top: 0;
        right: 0;
        height: 100%;
        max-width: 46%;
        object-fit: cover;
        object-position: right center;
        pointer-events: none;
        z-index: 1;
    }

    .banner-left-area {
        position: relative;
        z-index: 2;
    }

    .btn-back-link {
        font-size: 0.78rem;
        font-weight: 700;
        color: #1e5a37;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        margin-bottom: 0.35rem;
        transition: transform 0.15s ease, color 0.15s ease;
    }

    .btn-back-link:hover {
        color: #0e3720;
        transform: translateX(-2px);
    }

    .banner-title-box {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .banner-title-leaf-svg {
        width: 28px;
        height: 36px;
        flex-shrink: 0;
    }

    .banner-heading-text {
        font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        font-size: 1.45rem;
        font-weight: 800;
        color: #113620;
        margin: 0 0 0.1rem 0;
        letter-spacing: -0.3px;
        line-height: 1.15;
    }

    .banner-sub-text {
        font-size: 0.8rem;
        color: #496352;
        margin: 0;
    }

    /* 2. Wizard Step Bar */
    .wizard-steps-card {
        background: #ffffff;
        border: 1px solid #edf2ee;
        border-radius: 12px;
        padding: 0.65rem 1.75rem;
        margin-bottom: 1.15rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.02);
    }

    .wizard-step-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .wizard-step-num {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.82rem;
        font-weight: 700;
        background-color: #f1f5f9;
        color: #64748b;
        flex-shrink: 0;
        transition: all 0.2s ease;
    }

    .wizard-step-item.active .wizard-step-num {
        background-color: #123d24;
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(18, 61, 36, 0.2);
    }

    .wizard-step-meta {
        line-height: 1.15;
    }

    .wizard-step-title {
        font-size: 0.82rem;
        font-weight: 600;
        color: #64748b;
    }

    .wizard-step-item.active .wizard-step-title {
        font-weight: 700;
        color: #123d24;
    }

    .wizard-step-sub {
        font-size: 0.7rem;
        color: #94a3b8;
    }

    .wizard-step-item.active .wizard-step-sub {
        color: #7b8e83;
    }

    .wizard-step-line {
        flex: 1;
        max-width: 70px;
        height: 1px;
        background-color: #e2e8f0;
        margin: 0 0.85rem;
    }

    /* 3. Form Section Cards */
    .form-section-card {
        background: #ffffff;
        border: 1px solid #edf2ee;
        border-radius: 12px;
        padding: 1.25rem 1.45rem;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.02);
    }

    .form-section-title {
        font-size: 0.96rem;
        font-weight: 700;
        color: #123620;
        margin-bottom: 1.1rem;
        display: flex;
        align-items: center;
        gap: 0.45rem;
    }

    .form-label-custom {
        font-size: 0.8rem;
        font-weight: 600;
        color: #2b4233;
        margin-bottom: 0.35rem;
        display: block;
    }

    .input-icon-wrap {
        position: relative;
    }

    .input-icon-wrap .input-icon {
        position: absolute;
        top: 50%;
        left: 13px;
        transform: translateY(-50%);
        color: #718a7b;
        font-size: 0.9rem;
        pointer-events: none;
    }

    .input-icon-wrap.textarea-wrap .input-icon {
        top: 13px;
        transform: none;
    }

    .form-control-custom {
        height: 40px;
        background-color: #ffffff;
        border: 1px solid #d8e5dc;
        border-radius: 8px;
        padding-left: 38px;
        padding-right: 12px;
        font-size: 0.84rem;
        color: #1e3325;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .form-control-custom:focus {
        background-color: #ffffff;
        border-color: #2b7748;
        box-shadow: 0 0 0 3px rgba(43, 119, 72, 0.12);
        outline: none;
    }

    .form-control-custom::placeholder {
        color: #92a499;
        font-size: 0.82rem;
    }

    .textarea-custom {
        height: auto;
        min-height: 95px;
        padding-top: 9px;
        line-height: 1.4;
        resize: vertical;
    }

    .form-select-custom {
        height: 40px;
        background-color: #ffffff;
        border: 1px solid #d8e5dc;
        border-radius: 8px;
        padding-left: 28px;
        padding-right: 30px;
        font-size: 0.84rem;
        color: #1e3325;
        cursor: pointer;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .form-select-custom:focus {
        border-color: #2b7748;
        box-shadow: 0 0 0 3px rgba(43, 119, 72, 0.12);
        outline: none;
    }

    .select-wrap .status-indicator-dot {
        position: absolute;
        top: 50%;
        left: 14px;
        transform: translateY(-50%);
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background-color: #16a34a;
        pointer-events: none;
    }

    /* 4. Dropzone Area */
    .dropzone-box {
        border: 1.5px dashed #86efac;
        background-color: #f3faf5;
        border-radius: 10px;
        padding: 1.5rem 1rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .dropzone-box:hover, .dropzone-box.dragover {
        background-color: #eaf6ee;
        border-color: #22c55e;
    }

    .dropzone-cloud-icon {
        margin-bottom: 0.45rem;
    }

    .dropzone-title {
        font-size: 0.92rem;
        font-weight: 700;
        color: #113620;
        margin-bottom: 0.15rem;
    }

    .dropzone-sub {
        font-size: 0.78rem;
        color: #16a34a;
        margin-bottom: 0.65rem;
        text-decoration: underline;
        font-weight: 500;
    }

    .dropzone-hint {
        font-size: 0.7rem;
        color: #64748b;
        margin-bottom: 0.1rem;
    }

    .dropzone-hint-muted {
        font-size: 0.68rem;
        color: #64748b;
    }

    /* 5. Image Preview Box */
    .image-preview-card {
        background-color: #ffffff;
        border-top: 1px solid #f1f5f9;
        padding-top: 0.85rem;
    }

    .preview-label {
        font-size: 0.8rem;
        font-weight: 700;
        color: #1e293b;
    }

    .badge-image-selected {
        background-color: #dcfce7;
        color: #15803d;
        border-radius: 9999px;
        padding: 0.18rem 0.6rem;
        font-size: 0.7rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }

    .preview-photo-wrap {
        width: 100%;
        height: 130px;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04);
        margin: 0.45rem 0;
    }

    .preview-photo-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .preview-file-meta {
        font-size: 0.74rem;
        color: #334155;
        font-weight: 600;
    }

    .preview-file-sub {
        font-size: 0.68rem;
        color: #64748b;
        font-weight: normal;
    }

    .btn-preview-change {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 0.25rem 0.65rem;
        font-size: 0.74rem;
        font-weight: 600;
        color: #334155;
        transition: all 0.15s ease;
    }

    .btn-preview-change:hover {
        background: #f8fafc;
        border-color: #94a3b8;
    }

    .btn-preview-remove {
        background: #ffffff;
        border: 1px solid #fecaca;
        border-radius: 6px;
        padding: 0.25rem 0.65rem;
        font-size: 0.74rem;
        font-weight: 600;
        color: #ef4444;
        transition: all 0.15s ease;
    }

    .btn-preview-remove:hover {
        background: #fef2f2;
        border-color: #f87171;
    }

    /* 6. Footer Action Bar */
    .form-footer-action-bar {
        background-color: #edf6f0;
        border: 1px solid #dbeae0;
        border-radius: 12px;
        padding: 0.65rem 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 1.15rem;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.02);
    }

    .footer-info-note {
        font-style: italic;
        font-size: 0.78rem;
        color: #475569;
    }

    .footer-info-icon {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background-color: #123d24;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 700;
        font-family: serif;
        font-style: italic;
        flex-shrink: 0;
    }

    .btn-cancel-custom {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 0.42rem 1.15rem;
        font-size: 0.82rem;
        font-weight: 600;
        color: #334155;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        transition: all 0.15s ease;
    }

    .btn-cancel-custom:hover {
        background: #f8fafc;
        color: #0f172a;
    }

    .btn-save-custom {
        background-color: #123d24;
        border: 1px solid #123d24;
        color: #ffffff;
        border-radius: 8px;
        padding: 0.42rem 1.25rem;
        font-size: 0.82rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        box-shadow: 0 2px 6px rgba(18, 61, 36, 0.18);
        transition: all 0.15s ease;
    }

    .btn-save-custom:hover {
        background-color: #0b2617;
        border-color: #0b2617;
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(18, 61, 36, 0.25);
    }
</style>

<div class="garden-create-container">
    <!-- ==========================================================================
         1. TOP BANNER (Matching Mockup with Botanical Foliage & Motto)
         ========================================================================== -->
    <div class="garden-create-banner">
        <!-- Right Background Botanical Foliage & Cursive Motto Art -->
        <img src="{{ asset('images/banner-create-foliage.png') }}" alt="" class="banner-corner-foliage">

        <div class="banner-left-area">
            <a href="{{ route('gardens.index') }}" class="btn-back-link">
                <i class="bi bi-arrow-left"></i> Back to Gardens
            </a>
            <div class="banner-title-box">
                <!-- Tilted Green Leaf with Veins matching Reference Mockup -->
                <svg class="banner-title-leaf-svg" viewBox="0 0 34 42" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M7 38C6 33 9 27 13 20C17 13 24 5 30 4C30 9 29 17 25 24C20 31 14 37 7 38Z" fill="#1b5a34"/>
                    <path d="M5 40L23 12" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round"/>
                    <path d="M12 28L8 23" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round"/>
                    <path d="M15 23L20 25" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round"/>
                    <path d="M17 19L14 15" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round"/>
                    <path d="M19 16L24 18" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round"/>
                </svg>

                <div>
                    <h1 class="banner-heading-text">Add New Garden</h1>
                    <p class="banner-sub-text">Fill in the details to add a new garden to the system.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- ==========================================================================
         2. WIZARD STEP INDICATOR BAR
         ========================================================================== -->
    <div class="wizard-steps-card">
        <div class="wizard-step-item active">
            <div class="wizard-step-num">1</div>
            <div class="wizard-step-meta">
                <div class="wizard-step-title">Basic Information</div>
                <div class="wizard-step-sub">Garden name, location, description</div>
            </div>
        </div>

        <div class="wizard-step-line d-none d-md-block"></div>

        <div class="wizard-step-item">
            <div class="wizard-step-num">2</div>
            <div class="wizard-step-meta">
                <div class="wizard-step-title">Garden Details</div>
                <div class="wizard-step-sub">Size, status, image</div>
            </div>
        </div>

        <div class="wizard-step-line d-none d-md-block"></div>

        <div class="wizard-step-item">
            <div class="wizard-step-num">3</div>
            <div class="wizard-step-meta">
                <div class="wizard-step-title">Review & Save</div>
                <div class="wizard-step-sub">Check and save your garden</div>
            </div>
        </div>
    </div>

    <!-- ==========================================================================
         3. MAIN TWO-COLUMN FORM
         ========================================================================== -->
    <form action="{{ route('gardens.store') }}" method="POST" enctype="multipart/form-data" id="createGardenForm">
        @csrf

        <div class="row g-3">
            <!-- Left Column: Basic Info & Garden Details -->
            <div class="col-lg-7">
                <!-- Card 1: Basic Information -->
                <div class="form-section-card mb-3">
                    <h5 class="form-section-title">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" class="me-1">
                            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" stroke="#123620" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" stroke="#123620" stroke-width="2.2" stroke-linecap="round"/>
                        </svg>
                        Basic Information
                    </h5>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label-custom">Garden Name <span class="text-danger">*</span></label>
                            <div class="input-icon-wrap">
                                <i class="bi bi-flower2 input-icon"></i>
                                <input type="text"
                                       name="name"
                                       value="{{ old('name', $garden->name ?? '') }}"
                                       class="form-control form-control-custom @error('name') is-invalid @enderror"
                                       placeholder="Enter garden name"
                                       required>
                            </div>
                            @error('name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">Location <span class="text-danger">*</span></label>
                            <div class="input-icon-wrap">
                                <i class="bi bi-geo-alt input-icon"></i>
                                <input type="text"
                                       name="location"
                                       value="{{ old('location', $garden->location ?? '') }}"
                                       class="form-control form-control-custom @error('location') is-invalid @enderror"
                                       placeholder="Enter location"
                                       required>
                            </div>
                            @error('location')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label-custom">Description <span class="text-danger">*</span></label>
                        <div class="input-icon-wrap textarea-wrap">
                            <i class="bi bi-file-earmark-text input-icon"></i>
                            <textarea name="description"
                                      class="form-control form-control-custom textarea-custom @error('description') is-invalid @enderror"
                                      rows="3"
                                      placeholder="Enter garden description...">{{ old('description', $garden->description ?? '') }}</textarea>
                        </div>
                        @error('description')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Card 2: Garden Details -->
                <div class="form-section-card">
                    <h5 class="form-section-title">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#123620" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="me-1">
                            <path d="M7 21h10"/>
                            <path d="M12 21V11"/>
                            <path d="M12 11c-2.5-3-5.5-3-8-1 0 4 3 7 8 7"/>
                            <path d="M12 11c2.5-3 5.5-3 8-1 0 4-3 7-8 7"/>
                        </svg>
                        Garden Details
                    </h5>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label-custom">Size (in acres) <span class="text-danger">*</span></label>
                            <div class="input-icon-wrap">
                                <i class="bi bi-box-arrow-up-right input-icon"></i>
                                <input type="number"
                                       step="0.01"
                                       min="0.01"
                                       name="size"
                                       value="{{ old('size', $garden->size ?? '') }}"
                                       class="form-control form-control-custom @error('size') is-invalid @enderror"
                                       placeholder="Enter size (e.g. 2.5)"
                                       required>
                            </div>
                            @error('size')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">Status <span class="text-danger">*</span></label>
                            <div class="input-icon-wrap select-wrap position-relative">
                                <span class="status-indicator-dot" id="statusDot"></span>
                                <select name="status" class="form-select form-select-custom @error('status') is-invalid @enderror" id="statusSelect" required onchange="updateStatusDot(this.value)">
                                    <option value="active" {{ old('status', $garden->status ?? 'active') == 'active' ? 'selected' : '' }}>• Active</option>
                                    <option value="inactive" {{ old('status', $garden->status ?? '') == 'inactive' ? 'selected' : '' }}>• Inactive</option>
                                </select>
                            </div>
                            @error('status')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Garden Image Card -->
            <div class="col-lg-5">
                <div class="form-section-card h-100 d-flex flex-column justify-content-between">
                    <div>
                        <h5 class="form-section-title">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#123620" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-1">
                                <rect width="18" height="18" x="3" y="3" rx="2" ry="2"/>
                                <circle cx="9" cy="9" r="2"/>
                                <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/>
                            </svg>
                            Garden Image
                        </h5>

                        <!-- Dropzone Area -->
                        <div class="dropzone-box" id="dropzoneBox" onclick="document.getElementById('gardenImageInput').click();">
                            <input type="file"
                                   name="image"
                                   id="gardenImageInput"
                                   class="d-none"
                                   accept="image/jpeg,image/png,image/jpg,image/webp"
                                   onchange="handleImageSelection(this)">

                            <div class="dropzone-cloud-icon">
                                <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 14.899A7 7 0 1 1 15.71 8h1.79a4.5 4.5 0 0 1 2.5 8.242"/>
                                    <path d="M12 12v9"/>
                                    <path d="m8 16 4-4 4 4"/>
                                </svg>
                            </div>

                            <div class="dropzone-title">Drag & drop image here</div>
                            <div class="dropzone-sub">or click to browse</div>
                            <div class="dropzone-hint">Supported formats: JPG, PNG, JPEG</div>
                            <div class="dropzone-hint-muted">Recommended size: 800 × 600 px</div>
                        </div>
                        @error('image')
                            <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                        @enderror

                        <!-- Image Preview Section -->
                        <div class="image-preview-card mt-2" id="imagePreviewCard">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span class="preview-label">Image Preview</span>
                                <span class="badge-image-selected" id="imageBadge">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                                    Image selected
                                </span>
                            </div>

                            <div class="preview-photo-wrap">
                                <img id="previewImageElement"
                                     src="{{ asset('images/garden-gazebo-preview.png') }}"
                                     alt="Garden Preview"
                                     class="preview-photo-img">
                            </div>
                        </div>
                    </div>

                    <!-- Meta and Action Buttons -->
                    <div class="d-flex align-items-center justify-content-between pt-1 mt-1">
                        <div>
                            <div class="preview-file-meta" id="previewFileName">garden_photo.jpg</div>
                            <div class="preview-file-sub" id="previewFileSize">(245 KB)</div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="btn-preview-change" onclick="document.getElementById('gardenImageInput').click();">
                                <i class="bi bi-pencil me-1"></i> Change
                            </button>
                            <button type="button" class="btn-preview-remove" onclick="resetGardenPreview();">
                                <i class="bi bi-trash3 me-1"></i> Remove
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Footer Action Bar -->
        <div class="form-footer-action-bar">
            <div class="d-flex align-items-center gap-2">
                <div class="footer-info-icon">i</div>
                <span class="footer-info-note">Make sure all details are correct before saving. You can edit them later if needed.</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('gardens.index') }}" class="btn-cancel-custom">
                    <i class="bi bi-x-lg me-1" style="font-size: 0.72rem;"></i> Cancel
                </a>
                <button type="submit" class="btn-save-custom">
                    <i class="bi bi-floppy me-1"></i> Save Garden
                </button>
            </div>
        </div>
    </form>
</div>

<script>
    // Live Image Preview and Drag-and-Drop Handler
    function handleImageSelection(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            const reader = new FileReader();

            reader.onload = function(e) {
                const img = document.getElementById('previewImageElement');
                img.src = e.target.result;

                const sizeKB = (file.size / 1024).toFixed(0);
                document.getElementById('previewFileName').textContent = file.name;
                document.getElementById('previewFileSize').textContent = `(${sizeKB} KB)`;
                document.getElementById('imageBadge').style.display = 'inline-flex';
                document.getElementById('imagePreviewCard').style.display = 'block';
            };

            reader.readAsDataURL(file);
        }
    }

    function resetGardenPreview() {
        const fileInput = document.getElementById('gardenImageInput');
        fileInput.value = '';
        document.getElementById('previewImageElement').src = "{{ asset('images/garden-gazebo-preview.png') }}";
        document.getElementById('previewFileName').textContent = "No image";
        document.getElementById('previewFileSize').textContent = "(0 KB)";
        document.getElementById('imageBadge').style.display = 'none';
    }

    function updateStatusDot(val) {
        const dot = document.getElementById('statusDot');
        if (val === 'active') {
            dot.style.backgroundColor = '#16a34a';
        } else {
            dot.style.backgroundColor = '#94a3b8';
        }
    }

    // Drag and drop events on dropzone
    const dropzone = document.getElementById('dropzoneBox');
    if (dropzone) {
        ['dragenter', 'dragover'].forEach(eventName => {
            dropzone.addEventListener(eventName, (e) => {
                e.preventDefault();
                e.stopPropagation();
                dropzone.classList.add('dragover');
            }, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropzone.addEventListener(eventName, (e) => {
                e.preventDefault();
                e.stopPropagation();
                dropzone.classList.remove('dragover');
            }, false);
        });

        dropzone.addEventListener('drop', (e) => {
            const dt = e.dataTransfer;
            const files = dt.files;
            if (files.length > 0) {
                const fileInput = document.getElementById('gardenImageInput');
                fileInput.files = files;
                handleImageSelection(fileInput);
            }
        });
    }
</script>
@endsection
