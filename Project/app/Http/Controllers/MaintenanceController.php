<?php

namespace App\Http\Controllers;

use App\Models\Garden;
use App\Models\Maintenance;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MaintenanceController extends Controller
{
    /**
     * Display a listing of all maintenance schedules and tasks.
     */
    public function index(): View
    {
        $gardens = Garden::all();
        $tasks = Maintenance::with('garden')->latest()->get();

        $totalCount = $tasks->count();
        $pendingCount = $tasks->where('status', 'Pending')->count();
        $inProgressCount = $tasks->where('status', 'In Progress')->count();
        $completedCount = $tasks->where('status', 'Completed')->count();

        return view('maintenance.index', compact(
            'gardens',
            'tasks',
            'totalCount',
            'pendingCount',
            'inProgressCount',
            'completedCount'
        ));
    }

    /**
     * Store a newly created maintenance schedule in MySQL.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'garden_id' => ['required', 'exists:gardens,id'],
            'title'     => ['required', 'string', 'max:255'],
            'category'  => ['required', 'string'],
            'due_date'  => ['nullable', 'date'],
            'priority'  => ['required', 'in:High,Medium,Low'],
            'status'    => ['required', 'in:Pending,In Progress,Completed'],
            'notes'     => ['nullable', 'string', 'max:1000'],
        ]);

        Maintenance::create($validated);

        return redirect()
            ->route('maintenance.index')
            ->with('success', 'Maintenance task "' . $validated['title'] . '" was scheduled successfully!');
    }

    /**
     * Update task status (e.g., mark as Completed).
     */
    public function updateStatus(Request $request, Maintenance $maintenance): RedirectResponse
    {
        $newStatus = $request->input('status', 'Completed');
        $maintenance->update(['status' => $newStatus]);

        return redirect()
            ->route('maintenance.index')
            ->with('success', 'Task "' . $maintenance->title . '" marked as ' . $newStatus . '!');
    }

    /**
     * Remove the specified maintenance schedule from MySQL.
     */
    public function destroy(Maintenance $maintenance): RedirectResponse
    {
        $taskTitle = $maintenance->title;
        $maintenance->delete();

        return redirect()
            ->route('maintenance.index')
            ->with('success', 'Maintenance schedule "' . $taskTitle . '" was removed.');
    }
}
