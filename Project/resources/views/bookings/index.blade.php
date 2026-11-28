@extends('layouts.app')

@section('title', 'Customer Bookings – GardenCare')

@section('content')
<style>
    .badge-booking-pending {
        background-color: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
        font-weight: 600;
        padding: 0.35rem 0.65rem;
        border-radius: 20px;
        font-size: 0.78rem;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
    }
    .badge-booking-accepted {
        background-color: #e0f2fe;
        color: #0369a1;
        border: 1px solid #bae6fd;
        font-weight: 600;
        padding: 0.35rem 0.65rem;
        border-radius: 20px;
        font-size: 0.78rem;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
    }
    .badge-booking-inprogress,
    .badge-booking-pickedup {
        background-color: #ede9fe;
        color: #6d28d9;
        border: 1px solid #ddd6fe;
        font-weight: 600;
        padding: 0.35rem 0.65rem;
        border-radius: 20px;
        font-size: 0.78rem;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
    }
    .badge-booking-completed {
        background-color: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
        font-weight: 600;
        padding: 0.35rem 0.65rem;
        border-radius: 20px;
        font-size: 0.78rem;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
    }
    .badge-booking-rejected {
        background-color: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
        font-weight: 600;
        padding: 0.35rem 0.65rem;
        border-radius: 20px;
        font-size: 0.78rem;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
    }
    .status-tab-pill {
        padding: 0.45rem 0.95rem;
        border-radius: 24px;
        font-size: 0.82rem;
        font-weight: 600;
        text-decoration: none;
        color: #4b6354;
        background-color: #ffffff;
        border: 1px solid #e3ece6;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }
    .status-tab-pill:hover {
        background-color: #f0f7f2;
        color: var(--forest-primary);
    }
    .status-tab-pill.active {
        background-color: #276943;
        color: #ffffff;
        border-color: #276943;
    }
    .status-tab-pill.active .badge-count {
        background-color: rgba(255,255,255,0.25);
        color: #ffffff;
    }
    .badge-count {
        background-color: #f1f5f3;
        color: #276943;
        padding: 0.15rem 0.45rem;
        border-radius: 12px;
        font-size: 0.72rem;
    }

    /* Equal-sized 6-Card Stat Grid for Bookings (Identical Dimensions & Proportions) */
    .bookings-stat-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 0.85rem;
        margin-bottom: 1.5rem;
    }

    @media (max-width: 1399.98px) {
        .bookings-stat-grid {
            grid-template-columns: repeat(3, 1fr);
            gap: 0.85rem;
        }
    }

    @media (max-width: 767.98px) {
        .bookings-stat-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 0.75rem;
        }
    }

    @media (max-width: 480px) {
        .bookings-stat-grid {
            grid-template-columns: 1fr;
            gap: 0.65rem;
        }
    }

    .booking-stat-card {
        background: #ffffff;
        border: 1px solid #e3ebe5;
        border-radius: 14px;
        padding: 0.85rem 1rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        height: 100%;
        min-height: 86px;
        box-sizing: border-box;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.025);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        position: relative;
        overflow: hidden;
    }

    .booking-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.05);
    }

    .booking-stat-icon {
        width: 44px;
        height: 44px;
        min-width: 44px;
        min-height: 44px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1.25rem;
    }

    .booking-stat-info {
        min-width: 0;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .booking-stat-label {
        font-size: 0.78rem;
        font-weight: 600;
        color: #4b6152;
        margin-bottom: 0.15rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        line-height: 1.2;
    }

    .booking-stat-number {
        font-size: 1.6rem;
        font-weight: 700;
        line-height: 1.05;
        letter-spacing: -0.3px;
    }

    .icon-danger-red {
        background-color: #fee2e2;
        color: #dc2626;
    }

    .text-purple-custom {
        color: #7c3aed;
    }
</style>

<!-- Flash Messages -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-2" role="alert">
        <i class="bi bi-check-circle-fill fs-5 text-success"></i>
        <div class="fw-medium">{{ session('success') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-2" role="alert">
        <i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i>
        <div class="fw-medium">{{ session('error') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Page Header Card -->
<div class="card-saas p-0 mb-4">
    <div class="card-saas-header">
        <div class="d-flex align-items-center gap-2">
            <div class="brand-leaf-icon" style="width: 38px; height: 38px; font-size: 1.1rem; background-color: #276943;">
                <i class="bi bi-calendar2-check text-white"></i>
            </div>
            <div>
                <h5 class="mb-0 fw-bold text-dark">Customer Service Bookings</h5>
                <small class="text-muted">Review, verify, and track inbound maintenance requests submitted by clients</small>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('home') }}#services" target="_blank" class="btn btn-sm btn-outline-success">
                <i class="bi bi-eye"></i> View Public Booking Form
            </a>
        </div>
    </div>
</div>

<!-- Stat Metric Cards (Identical Dimensions, Proportions & Equal Size) -->
<div class="bookings-stat-grid mb-4">
    <!-- 1. Total Requests -->
    <div class="booking-stat-card">
        <div class="booking-stat-icon icon-plant-blue">
            <i class="bi bi-inbox-fill"></i>
        </div>
        <div class="booking-stat-info">
            <div class="booking-stat-label" title="Total Requests">Total Requests</div>
            <div class="booking-stat-number text-dark">{{ $counts['all'] ?? 0 }}</div>
        </div>
    </div>

    <!-- 2. Pending -->
    <div class="booking-stat-card">
        <div class="booking-stat-icon icon-wrench-orange">
            <i class="bi bi-hourglass-split"></i>
        </div>
        <div class="booking-stat-info">
            <div class="booking-stat-label" title="Pending">Pending</div>
            <div class="booking-stat-number text-warning">{{ $counts['pending'] ?? 0 }}</div>
        </div>
    </div>

    <!-- 3. Accepted -->
    <div class="booking-stat-card">
        <div class="booking-stat-icon icon-plant-blue">
            <i class="bi bi-hand-thumbs-up-fill"></i>
        </div>
        <div class="booking-stat-info">
            <div class="booking-stat-label" title="Accepted">Accepted</div>
            <div class="booking-stat-number text-primary">{{ $counts['accepted'] ?? 0 }}</div>
        </div>
    </div>

    <!-- 4. In Progress -->
    <div class="booking-stat-card">
        <div class="booking-stat-icon icon-check-purple">
            <i class="bi bi-arrow-repeat"></i>
        </div>
        <div class="booking-stat-info">
            <div class="booking-stat-label" title="In Progress">In Progress</div>
            <div class="booking-stat-number text-purple-custom">{{ $counts['in_progress'] ?? 0 }}</div>
        </div>
    </div>

    <!-- 5. Completed -->
    <div class="booking-stat-card">
        <div class="booking-stat-icon icon-leaf-green">
            <i class="bi bi-check-circle-fill"></i>
        </div>
        <div class="booking-stat-info">
            <div class="booking-stat-label" title="Completed">Completed</div>
            <div class="booking-stat-number text-success">{{ $counts['completed'] ?? 0 }}</div>
        </div>
    </div>

    <!-- 6. Rejected -->
    <div class="booking-stat-card">
        <div class="booking-stat-icon icon-danger-red">
            <i class="bi bi-x-circle-fill"></i>
        </div>
        <div class="booking-stat-info">
            <div class="booking-stat-label" title="Rejected">Rejected</div>
            <div class="booking-stat-number text-danger">{{ $counts['rejected'] ?? 0 }}</div>
        </div>
    </div>
</div>

<!-- Search & Status Filter Bar -->
<div class="card-saas p-3 mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <!-- Status Filter Pills -->
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('bookings.index', array_merge(request()->except('status', 'page'), ['status' => 'all'])) }}" 
               class="status-tab-pill {{ empty($status) || $status === 'all' ? 'active' : '' }}">
                <span>All</span>
                <span class="badge-count">{{ $counts['all'] }}</span>
            </a>
            <a href="{{ route('bookings.index', array_merge(request()->except('status', 'page'), ['status' => 'Pending'])) }}" 
               class="status-tab-pill {{ $status === 'Pending' ? 'active' : '' }}">
                <span>Pending</span>
                <span class="badge-count">{{ $counts['pending'] }}</span>
            </a>
            <a href="{{ route('bookings.index', array_merge(request()->except('status', 'page'), ['status' => 'Accepted'])) }}" 
               class="status-tab-pill {{ $status === 'Accepted' ? 'active' : '' }}">
                <span>Accepted</span>
                <span class="badge-count">{{ $counts['accepted'] }}</span>
            </a>
            <a href="{{ route('bookings.index', array_merge(request()->except('status', 'page'), ['status' => 'in_progress'])) }}" 
               class="status-tab-pill {{ in_array($status, ['in_progress', 'In Progress', 'picked_up', 'Picked Up']) ? 'active' : '' }}">
                <span>In Progress</span>
                <span class="badge-count">{{ $counts['in_progress'] ?? 0 }}</span>
            </a>
            <a href="{{ route('bookings.index', array_merge(request()->except('status', 'page'), ['status' => 'Completed'])) }}" 
               class="status-tab-pill {{ $status === 'Completed' ? 'active' : '' }}">
                <span>Completed</span>
                <span class="badge-count">{{ $counts['completed'] }}</span>
            </a>
            <a href="{{ route('bookings.index', array_merge(request()->except('status', 'page'), ['status' => 'Rejected'])) }}" 
               class="status-tab-pill {{ $status === 'Rejected' ? 'active' : '' }}">
                <span>Rejected</span>
                <span class="badge-count">{{ $counts['rejected'] }}</span>
            </a>
        </div>

        <!-- Search Form -->
        <form method="GET" action="{{ route('bookings.index') }}" class="d-flex align-items-center gap-2">
            @if(!empty($status) && $status !== 'all')
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <div class="input-group input-group-sm" style="min-width: 260px;">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="search" class="form-control border-start-0" placeholder="Search customer, phone, service..." value="{{ $search }}">
                @if($search)
                    <a href="{{ route('bookings.index', request()->except('search', 'page')) }}" class="btn btn-outline-secondary" title="Clear Search">
                        <i class="bi bi-x"></i>
                    </a>
                @endif
            </div>
            <button type="submit" class="btn btn-sm btn-saas-green px-3">Search</button>
        </form>
    </div>
</div>

<!-- Bookings Table Card -->
<div class="card-saas p-0 overflow-hidden">
    <div class="p-3 px-4 bg-light border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="fw-semibold text-dark d-flex align-items-center gap-2">
            <i class="bi bi-table text-success"></i> Customer Service Bookings Log
        </div>
        <div>
            <span class="badge bg-white text-dark border px-3 py-2 small">
                <i class="bi bi-database me-1 text-primary"></i> Stored in MySQL ({{ $bookings->total() }} Total)
            </span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table-saas align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 60px;" class="ps-4">Ref #</th>
                    <th>Customer Name</th>
                    <th>Phone / Contact</th>
                    <th>Requested Service</th>
                    <th>Preferred Date</th>
                    <th>Garden Size</th>
                    <th>Status</th>
                    <th style="width: 160px;">Update Status</th>
                    <th class="text-center" style="width: 100px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                    <tr>
                        <td class="ps-4 fw-bold text-muted">
                            #BK-{{ $booking->id }}
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $booking->customer_name }}</div>
                            <small class="text-muted d-block text-truncate" style="max-width: 220px;" title="{{ $booking->address }}">
                                <i class="bi bi-geo-alt text-danger me-1"></i>{{ $booking->address }}
                            </small>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-1">
                                <span class="fw-medium text-dark font-monospace small">{{ $booking->phone_number }}</span>
                            </div>
                            <div class="d-flex gap-2 mt-1">
                                <a href="tel:{{ $booking->phone_number }}" class="text-decoration-none small text-primary" title="Call">
                                    <i class="bi bi-telephone me-1"></i>Call
                                </a>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $booking->phone_number) }}?text={{ urlencode('Hello ' . $booking->customer_name . ', regarding your GardenCare booking #' . $booking->id . ' for ' . $booking->service_name) }}" 
                                   target="_blank" class="text-decoration-none small text-success" title="Chat on WhatsApp">
                                    <i class="bi bi-whatsapp me-1"></i>WhatsApp
                                </a>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1">
                                {{ $booking->service_name }}
                            </span>
                        </td>
                        <td>
                            <div class="fw-medium text-dark">
                                <i class="bi bi-calendar3 me-1 text-muted small"></i>
                                {{ $booking->preferred_date ? $booking->preferred_date->format('M d, Y') : 'N/A' }}
                            </div>
                            <small class="text-muted">{{ $booking->created_at ? $booking->created_at->diffForHumans() : '' }}</small>
                        </td>
                        <td>
                            <span class="small text-muted">{{ $booking->formatted_garden_size }}</span>
                        </td>
                        <td>
                            <span class="{{ $booking->status_badge_class }}">
                                @if($booking->status === 'Pending')
                                    <i class="bi bi-hourglass-split"></i>
                                @elseif($booking->status === 'Accepted')
                                    <i class="bi bi-check"></i>
                                @elseif(in_array($booking->status, ['in_progress', 'In Progress', 'picked_up', 'Picked Up']))
                                    <i class="bi bi-arrow-repeat"></i>
                                @elseif($booking->status === 'Completed')
                                    <i class="bi bi-check2-circle"></i>
                                @elseif($booking->status === 'Rejected')
                                    <i class="bi bi-x-circle"></i>
                                @endif
                                {{ $booking->status_label }}
                            </span>
                        </td>
                        <td>
                            <!-- Quick Status Update Form -->
                            <form action="{{ route('bookings.updateStatus', $booking) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()" style="font-size: 0.78rem;">
                                    <option value="Pending" {{ $booking->status === 'Pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="Accepted" {{ $booking->status === 'Accepted' ? 'selected' : '' }}>Accepted</option>
                                    <option value="in_progress" {{ in_array($booking->status, ['in_progress', 'In Progress', 'picked_up', 'Picked Up']) ? 'selected' : '' }}>In Progress</option>
                                    <option value="Completed" {{ $booking->status === 'Completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="Rejected" {{ $booking->status === 'Rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                            </form>
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex gap-1 align-items-center">
                                <!-- View Details Button -->
                                <button type="button" class="btn btn-sm btn-outline-primary" 
                                        onclick="openBookingDetailModal({{ json_encode($booking) }})"
                                        title="View Full Booking Details">
                                    <i class="bi bi-eye"></i>
                                </button>

                                <!-- Delete Form -->
                                <form action="{{ route('bookings.destroy', $booking) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to permanently delete Booking #BK-{{ $booking->id }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Booking">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="p-5 text-center text-muted">
                            <i class="bi bi-calendar-x fs-1 text-muted opacity-50 mb-2"></i>
                            <h6 class="fw-bold text-dark mt-2">No Bookings Found</h6>
                            <p class="small text-muted mb-3">
                                @if($search || ($status && $status !== 'all'))
                                    No records match your active search or filter criteria.
                                @else
                                    Customer booking requests submitted on the public website will appear here in real-time.
                                @endif
                            </p>
                            @if($search || ($status && $status !== 'all'))
                                <a href="{{ route('bookings.index') }}" class="btn btn-saas-green btn-sm">
                                    <i class="bi bi-arrow-repeat"></i> Reset All Filters
                                </a>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination Footer -->
    @if($bookings->hasPages())
        <div class="p-3 px-4 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="small text-muted">Showing {{ $bookings->firstItem() }} to {{ $bookings->lastItem() }} of {{ $bookings->total() }} bookings</span>
            <div>
                {{ $bookings->links() }}
            </div>
        </div>
    @elseif($bookings->count() > 0)
        <div class="p-3 px-4 border-top text-muted small d-flex justify-content-between align-items-center">
            <span>Showing {{ $bookings->count() }} customer bookings</span>
            <span>All records encrypted &amp; verified</span>
        </div>
    @endif
</div>

<!-- Modal: Comprehensive Booking Details & Status Update -->
<div class="modal fade" id="bookingDetailModal" tabindex="-1" aria-labelledby="bookingDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #18442a 0%, #0d2818 100%);">
                <div>
                    <span class="badge bg-white bg-opacity-20 text-white mb-1" id="modalRefBadge">Booking Ref #BK-0</span>
                    <h5 class="modal-title fw-bold" id="bookingDetailModalLabel">Customer Booking Details</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4 mb-4">
                    <!-- Left: Customer & Service Profile -->
                    <div class="col-md-6 border-end">
                        <h6 class="fw-bold text-dark mb-3">
                            <i class="bi bi-person-circle text-success me-1"></i> Customer Profile
                        </h6>
                        <table class="table table-sm table-borderless small mb-0">
                            <tr>
                                <td class="text-muted" style="width: 130px;">Customer Name:</td>
                                <td class="fw-bold text-dark" id="modalCustomerName">-</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Phone Number:</td>
                                <td class="fw-bold font-monospace" id="modalCustomerPhone">-</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Property Address:</td>
                                <td class="fw-medium text-dark" id="modalCustomerAddress">-</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Garden Size:</td>
                                <td class="fw-medium text-dark" id="modalGardenSize">-</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Submitted On:</td>
                                <td class="text-muted" id="modalSubmittedAt">-</td>
                            </tr>
                        </table>
                    </div>

                    <!-- Right: Service & Schedule Details -->
                    <div class="col-md-6">
                        <h6 class="fw-bold text-dark mb-3">
                            <i class="bi bi-flower1 text-success me-1"></i> Service Specifications
                        </h6>
                        <table class="table table-sm table-borderless small mb-0">
                            <tr>
                                <td class="text-muted" style="width: 130px;">Service Name:</td>
                                <td class="fw-bold text-success" id="modalServiceName">-</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Preferred Date:</td>
                                <td class="fw-bold text-dark" id="modalPreferredDate">-</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Current Status:</td>
                                <td id="modalCurrentStatusBadge">-</td>
                            </tr>
                        </table>

                        <div class="mt-3 p-3 bg-light rounded-3 border">
                            <strong class="d-block small text-dark mb-1">
                                <i class="bi bi-chat-left-text text-muted me-1"></i> Special Instructions:
                            </strong>
                            <p class="small text-muted mb-0" id="modalSpecialNotes">No special instructions provided.</p>
                        </div>
                    </div>
                </div>

                <!-- Admin Status Update Section -->
                <div class="p-3 bg-light border rounded-3">
                    <h6 class="fw-bold text-dark mb-2">
                        <i class="bi bi-pencil-square text-primary me-1"></i> Update Booking Status &amp; Admin Notes
                    </h6>
                    <form id="modalStatusUpdateForm" method="POST" action="">
                        @csrf
                        @method('PATCH')
                        <div class="row g-2 align-items-center">
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold text-dark">Change Status</label>
                                <select name="status" class="form-select" id="modalStatusSelect" required>
                                    <option value="Pending">Pending</option>
                                    <option value="Accepted">Accepted</option>
                                    <option value="in_progress">In Progress</option>
                                    <option value="Completed">Completed</option>
                                    <option value="Rejected">Rejected</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-dark">Admin Internal Notes (Optional)</label>
                                <input type="text" name="admin_notes" class="form-control" placeholder="e.g. Assigned to John; visited at 10 AM..." id="modalAdminNotes">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-saas-green w-100 py-2 mt-auto">
                                    <i class="bi bi-check-lg"></i> Save
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function openBookingDetailModal(booking) {
        document.getElementById('modalRefBadge').innerText = 'Booking Ref #BK-' + booking.id;
        document.getElementById('modalCustomerName').innerText = booking.customer_name;
        document.getElementById('modalCustomerPhone').innerHTML = booking.phone_number + 
            ' <a href="tel:' + booking.phone_number + '" class="ms-1 text-primary"><i class="bi bi-telephone"></i></a>' +
            ' <a href="https://wa.me/' + booking.phone_number.replace(/[^0-9]/g, '') + '" target="_blank" class="ms-1 text-success"><i class="bi bi-whatsapp"></i></a>';
        document.getElementById('modalCustomerAddress').innerText = booking.address;
        
        let sizeFormatted = booking.garden_size;
        if (sizeFormatted === 'small') sizeFormatted = 'Small (< 500 sq ft)';
        else if (sizeFormatted === 'medium') sizeFormatted = 'Medium (500 - 2,000 sq ft)';
        else if (sizeFormatted === 'large') sizeFormatted = 'Large (> 2,000 sq ft)';
        else if (sizeFormatted === 'commercial') sizeFormatted = 'Commercial / Institutional';
        document.getElementById('modalGardenSize').innerText = sizeFormatted;

        document.getElementById('modalServiceName').innerText = booking.service_name;
        document.getElementById('modalPreferredDate').innerText = booking.preferred_date ? booking.preferred_date.substring(0, 10) : 'N/A';
        document.getElementById('modalSubmittedAt').innerText = booking.created_at ? booking.created_at.substring(0, 10) : 'N/A';
        document.getElementById('modalSpecialNotes').innerText = booking.special_instructions || 'None provided.';
        
        // Current status badge
        let badgeClass = 'badge-booking-pending';
        let displayStatus = booking.status;
        let iconHtml = '<i class="bi bi-hourglass-split"></i>';

        if (booking.status === 'Accepted') {
            badgeClass = 'badge-booking-accepted';
            iconHtml = '<i class="bi bi-check"></i>';
        } else if (booking.status === 'in_progress' || booking.status === 'In Progress' || booking.status === 'picked_up' || booking.status === 'Picked Up') {
            badgeClass = 'badge-booking-inprogress';
            displayStatus = 'In Progress';
            iconHtml = '<i class="bi bi-arrow-repeat"></i>';
        } else if (booking.status === 'Completed') {
            badgeClass = 'badge-booking-completed';
            iconHtml = '<i class="bi bi-check2-circle"></i>';
        } else if (booking.status === 'Rejected') {
            badgeClass = 'badge-booking-rejected';
            iconHtml = '<i class="bi bi-x-circle"></i>';
        }
        
        document.getElementById('modalCurrentStatusBadge').innerHTML = '<span class="' + badgeClass + '">' + iconHtml + ' ' + displayStatus + '</span>';
        
        // Set update form action and values
        document.getElementById('modalStatusUpdateForm').action = '/bookings/' + booking.id + '/status';
        let selectVal = booking.status;
        if (selectVal === 'Picked Up' || selectVal === 'picked_up' || selectVal === 'In Progress') {
            selectVal = 'in_progress';
        }
        document.getElementById('modalStatusSelect').value = selectVal;
        document.getElementById('modalAdminNotes').value = booking.admin_notes || '';

        const modal = new bootstrap.Modal(document.getElementById('bookingDetailModal'));
        modal.show();
    }
</script>
@endsection
