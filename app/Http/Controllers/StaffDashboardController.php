<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Complaint;
use Illuminate\View\View;

class StaffDashboardController extends Controller
{
    /**
     * Display the administrator dashboard.
     */
    public function admin(): View
    {
        return view('admin.dashboard', $this->buildDashboardData());
    }

    /**
     * Display the staff (petugas) dashboard.
     */
    public function petugas(): View
    {
        return view('petugas.dashboard', $this->buildDashboardData());
    }

    /**
     * Gather shared complaint statistics, category summary, and active queue tickets.
     *
     * @return array<string, mixed>
     */
    private function buildDashboardData(): array
    {
        $stats = [
            'total' => Complaint::count(),
            'pending' => Complaint::where('status', Complaint::STATUS_PENDING)->count(),
            'in_progress' => Complaint::where('status', Complaint::STATUS_IN_PROGRESS)->count(),
            'resolved' => Complaint::where('status', Complaint::STATUS_RESOLVED)->count(),
            'rejected' => Complaint::where('status', Complaint::STATUS_REJECTED)->count(),
        ];

        $categorySummary = Category::withCount('complaints')
            ->orderByDesc('complaints_count')
            ->orderBy('name')
            ->get();

        $actionableComplaints = Complaint::with(['user', 'category'])
            ->whereIn('status', [Complaint::STATUS_PENDING, Complaint::STATUS_IN_PROGRESS])
            ->latest()
            ->take(10)
            ->get();

        return compact('stats', 'categorySummary', 'actionableComplaints');
    }
}
