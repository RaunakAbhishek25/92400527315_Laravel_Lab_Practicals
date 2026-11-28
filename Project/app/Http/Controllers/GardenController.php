<?php

namespace App\Http\Controllers;

use App\Models\Garden;
use App\Services\GardenServiceCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GardenController extends Controller
{
    /**
     * Display the public botanical landing page.
     */
    public function home(): View
    {
        $featuredGardens = Garden::latest()->take(4)->get();
        $services = GardenServiceCatalog::all();
        return view('home', compact('featuredGardens', 'services'));
    }

    /**
     * Display the dynamic service details page.
     */
    public function serviceShow(string $slug): View
    {
        $service = GardenServiceCatalog::findOrFail($slug);
        $allServices = GardenServiceCatalog::all();
        $relatedServices = GardenServiceCatalog::getRelated($service['slug'], 3);

        return view('services.show', compact('service', 'allServices', 'relatedServices'));
    }

    /**
     * Display the executive dashboard with counts and recent gardens.
     */
    public function dashboard(): View
    {
        $totalGardens = Garden::count();
        $activeGardens = Garden::where('status', 'active')->count();
        $inactiveGardens = Garden::where('status', 'inactive')->count();
        $totalAcres = Garden::sum('size');
        $recentGardens = Garden::latest()->take(5)->get();
        $totalTasks = \App\Models\Maintenance::where('status', '!=', 'Completed')->count();
        $completedTasks = \App\Models\Maintenance::where('status', 'Completed')->count();
        $totalBookings = \App\Models\Booking::count();
        $pendingBookings = \App\Models\Booking::where('status', 'Pending')->count();
        $recentBookings = \App\Models\Booking::latest()->take(5)->get();

        return view('dashboard', compact(
            'totalGardens',
            'activeGardens',
            'inactiveGardens',
            'totalAcres',
            'recentGardens',
            'totalTasks',
            'completedTasks',
            'totalBookings',
            'pendingBookings',
            'recentBookings'
        ));
    }

    /**
     * Display the maintenance schedule and task tracker.
     */
    public function maintenance(): View
    {
        $gardens = Garden::all();
        return view('maintenance.index', compact('gardens'));
    }

    /**
     * Display a paginated listing of gardens with optional search query.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');

        $gardens = Garden::query()
            ->search($search)
            ->latest()
            ->paginate(6)
            ->withQueryString();

        return view('gardens.index', compact('gardens', 'search'));
    }

    /**
     * Show the form for creating a new garden record.
     */
    public function create(): View
    {
        $garden = new Garden();
        return view('gardens.create', compact('garden'));
    }

    /**
     * Store a newly created garden in the MySQL database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'size' => ['required', 'numeric', 'min:0.01', 'max:99999'],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:active,inactive'],
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('gardens', 'public');
        }

        $garden = Garden::create($validated);

        return redirect()
            ->route('gardens.show', $garden)
            ->with('success', 'Garden "' . $garden->name . '" has been successfully registered!');
    }

    /**
     * Display the specified garden's complete details.
     */
    public function show(Garden $garden): View
    {
        return view('gardens.show', compact('garden'));
    }

    /**
     * Show the form for editing the specified garden.
     */
    public function edit(Garden $garden): View
    {
        return view('gardens.edit', compact('garden'));
    }

    /**
     * Update the specified garden in MySQL storage.
     */
    public function update(Request $request, Garden $garden): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'size' => ['required', 'numeric', 'min:0.01', 'max:99999'],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:active,inactive'],
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            // Delete previously uploaded photo if present
            if ($garden->image && Storage::disk('public')->exists($garden->image)) {
                Storage::disk('public')->delete($garden->image);
            }
            $validated['image'] = $request->file('image')->store('gardens', 'public');
        }

        $garden->update($validated);

        return redirect()
            ->route('gardens.show', $garden)
            ->with('success', 'Garden "' . $garden->name . '" was updated successfully!');
    }

    /**
     * Remove the specified garden and its associated image from storage.
     */
    public function destroy(Garden $garden): RedirectResponse
    {
        $gardenName = $garden->name;

        // Clean up stored image file if exists
        if ($garden->image && Storage::disk('public')->exists($garden->image)) {
            Storage::disk('public')->delete($garden->image);
        }

        $garden->delete();

        return redirect()
            ->route('gardens.index')
            ->with('success', 'Garden "' . $gardenName . '" was permanently removed.');
    }
}
