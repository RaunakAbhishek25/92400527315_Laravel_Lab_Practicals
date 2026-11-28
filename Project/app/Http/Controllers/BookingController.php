<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Store a new service booking request from customer.
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'service_name' => ['required', 'string', 'max:255'],
            'customer_name' => ['required', 'string', 'min:2', 'max:255'],
            'phone_number' => ['required', 'string', 'min:6', 'max:30'],
            'preferred_date' => ['required', 'date'],
            'garden_size' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'min:3', 'max:500'],
            'special_instructions' => ['nullable', 'string', 'max:2000'],
        ]);

        // Prevent duplicate submissions within the last 5 minutes
        $recentDuplicate = Booking::where('customer_name', $validated['customer_name'])
            ->where('phone_number', $validated['phone_number'])
            ->where('service_name', $validated['service_name'])
            ->latest()
            ->first();

        if ($recentDuplicate && $recentDuplicate->created_at && $recentDuplicate->created_at->gt(now()->subMinutes(5))) {
            $msg = 'A booking request with identical details was already received recently (Booking #' . $recentDuplicate->id . '). Our team will contact you shortly.';

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $msg,
                    'duplicate' => true,
                    'booking' => $recentDuplicate,
                ], 422);
            }

            return back()->with('error', $msg)->withInput();
        }

        // Set initial status to Pending
        $validated['status'] = Booking::STATUS_PENDING;

        // Persist booking in MySQL database
        $booking = Booking::create($validated);

        $successMessage = 'Thank you, ' . $booking->customer_name . '! Your booking request for ' . $booking->service_name . ' has been recorded (Booking Ref #' . $booking->id . '). Our team will contact you shortly.';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $successMessage,
                'booking_id' => $booking->id,
                'booking' => $booking,
            ], 201);
        }

        return back()->with('success', $successMessage);
    }

    /**
     * Display all submitted bookings in the protected Admin Panel.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $status = $request->query('status');

        $inProgressCount = Booking::whereIn('status', [Booking::STATUS_IN_PROGRESS, 'In Progress', 'picked_up', 'Picked Up'])->count();

        $counts = [
            'all' => Booking::count(),
            'pending' => Booking::where('status', Booking::STATUS_PENDING)->count(),
            'accepted' => Booking::where('status', Booking::STATUS_ACCEPTED)->count(),
            'in_progress' => $inProgressCount,
            'picked_up' => $inProgressCount,
            'completed' => Booking::where('status', Booking::STATUS_COMPLETED)->count(),
            'rejected' => Booking::where('status', Booking::STATUS_REJECTED)->count(),
        ];

        $bookings = Booking::query()
            ->search($search)
            ->status($status)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('bookings.index', compact('bookings', 'counts', 'search', 'status'));
    }

    /**
     * Display the specified booking details.
     */
    public function show(Booking $booking): JsonResponse|View
    {
        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'booking' => $booking,
                'status_label' => $booking->status_label,
                'formatted_date' => $booking->preferred_date ? $booking->preferred_date->format('M d, Y') : 'N/A',
                'created_date' => $booking->created_at ? $booking->created_at->format('M d, Y h:i A') : 'N/A',
                'formatted_size' => $booking->formatted_garden_size,
            ]);
        }

        return view('bookings.show', compact('booking'));
    }

    /**
     * Update the status and optional admin notes of a booking.
     */
    public function updateStatus(Request $request, Booking $booking): JsonResponse|RedirectResponse
    {
        $allowedStatuses = [
            Booking::STATUS_PENDING,
            Booking::STATUS_ACCEPTED,
            Booking::STATUS_IN_PROGRESS,
            'In Progress',
            'picked_up',
            'Picked Up',
            Booking::STATUS_COMPLETED,
            Booking::STATUS_REJECTED,
        ];

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:' . implode(',', $allowedStatuses)],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $oldStatus = $booking->status_label;
        $targetStatus = $validated['status'];

        // Normalize In Progress variants to 'in_progress' database value
        $clean = strtolower(str_replace([' ', '_', '-'], '', $targetStatus));
        if ($clean === 'inprogress' || $clean === 'pickedup') {
            $targetStatus = Booking::STATUS_IN_PROGRESS;
        }

        $booking->status = $targetStatus;

        if ($request->has('admin_notes')) {
            $booking->admin_notes = $validated['admin_notes'];
        }

        $booking->save();

        $message = "Booking #{$booking->id} status updated from {$oldStatus} to {$booking->status_label}.";

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'booking' => $booking,
                'status_label' => $booking->status_label,
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Remove the specified booking from the database.
     */
    public function destroy(Booking $booking): JsonResponse|RedirectResponse
    {
        $id = $booking->id;
        $customer = $booking->customer_name;
        $booking->delete();

        $message = "Booking #{$id} ({$customer}) was successfully deleted.";

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }
}
