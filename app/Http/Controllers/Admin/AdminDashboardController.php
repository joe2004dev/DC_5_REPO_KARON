<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\User;
use Inertia\Inertia;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $statusCounts = Complaint::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        return Inertia::render('Admin/Dashboard', [
            'summary' => [
                'total' => Complaint::count(),
                'pending' => $statusCounts['pending'] ?? 0,
                'in_progress' => $statusCounts['in_progress'] ?? 0,
                'resolved' => $statusCounts['resolved'] ?? 0,
            ],
            'users' => [
                'total' => User::count(),
                'admins' => User::where('role', 'admin')->count(),
            ],
            'recent' => Complaint::with('user')->latest()->take(5)->get(),
        ]);
    }
}
