<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\LeaveRequest;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        // 4 pengumuman terbaru yang sudah dipublikasikan
        $announcements = Announcement::published()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(4)
            ->get();

        // Ringkasan pengajuan cuti milik karyawan yang sedang login
        $leaveCounts = $user->leaveRequests()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $leaveStats = [
            'total' => (int) $leaveCounts->sum(),
            'pending' => (int) ($leaveCounts['pending'] ?? 0),
            'approved' => (int) ($leaveCounts['approved'] ?? 0),
            'rejected' => (int) ($leaveCounts['rejected'] ?? 0),
        ];

        // 3 pengajuan terbaru
        $recentLeaveRequests = $user->leaveRequests()
            ->latest()
            ->take(3)
            ->get();

        // Cuti disetujui terdekat yang belum berakhir
        $upcomingLeave = $user->leaveRequests()
            ->where('status', LeaveRequest::STATUS_APPROVED)
            ->whereDate('end_date', '>=', today())
            ->orderBy('start_date')
            ->first();

        return view('employee.dashboard', compact(
            'user',
            'announcements',
            'leaveStats',
            'recentLeaveRequests',
            'upcomingLeave'
        ));
    }
}
