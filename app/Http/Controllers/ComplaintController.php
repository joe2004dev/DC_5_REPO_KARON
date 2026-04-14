<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class ComplaintController extends Controller
{
    public function index()
    {
        $complaints = Complaint::with('user')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return Inertia::render('Complaints/Index', [
            'complaints' => $complaints,
        ]);
    }

    public function create()
    {
        return Inertia::render('Complaints/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        Complaint::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'description' => $validated['description'],
            'status' => 'pending', // ensure default
        ]);

        return redirect()
            ->route('complaints.index')
            ->with('success', 'Complaint submitted successfully.');
    }

    public function show(Complaint $complaint)
    {
        if ($complaint->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        return Inertia::render('Complaints/Show', [
            'complaint' => $complaint->load('user'),
        ]);
    }

    public function edit(Complaint $complaint)
    {
        if ($complaint->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        return Inertia::render('Complaints/Edit', [
            'complaint' => $complaint->load('user'),
        ]);
    }

    public function update(Request $request, Complaint $complaint)
    {
        if ($complaint->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:pending,in_progress,resolved',
        ]);

        $complaint->update($validated);

        return redirect()
            ->route('complaints.index')
            ->with('success', 'Complaint updated successfully.');
    }

    public function destroy(Complaint $complaint)
    {
        if ($complaint->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $complaint->delete();

        return redirect()
            ->route('complaints.index')
            ->with('success', 'Complaint deleted.');
    }

    // API endpoint (for Axios)
    public function apiIndex()
    {
        return response()->json(
            Complaint::with('user')->latest()->get()
        );
    }

    public function apiSummary()
    {
        $statusCounts = Complaint::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        return response()->json([
            'total' => Complaint::count(),
            'pending' => $statusCounts['pending'] ?? 0,
            'in_progress' => $statusCounts['in_progress'] ?? 0,
            'resolved' => $statusCounts['resolved'] ?? 0,
            'recent' => Complaint::with('user')->latest()->take(3)->get(),
        ]);
    }
}
