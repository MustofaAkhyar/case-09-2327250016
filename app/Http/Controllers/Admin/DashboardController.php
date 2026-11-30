<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // Jumlah karyawan per status pendaftaran
        $employeeCounts = User::employees()
            ->selectRaw('registration_status, COUNT(*) as total')
            ->groupBy('registration_status')
            ->pluck('total', 'registration_status');

        // Jumlah pengumuman per status
        $announcementCounts = Announcement::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // Jumlah pengajuan cuti per status
        $leaveCounts = LeaveRequest::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $stats = [
            'employees_total' => (int) $employeeCounts->sum(),
            'employees_approved' => (int) ($employeeCounts['approved'] ?? 0),
            'employees_pending' => (int) ($employeeCounts['pending'] ?? 0),
            'employees_rejected' => (int) ($employeeCounts['rejected'] ?? 0),
            'announcements_total' => (int) $announcementCounts->sum(),
            'announcements_published' => (int) ($announcementCounts['published'] ?? 0),
            'announcements_draft' => (int) ($announcementCounts['draft'] ?? 0),
            'leave_total' => (int) $leaveCounts->sum(),
            'leave_pending' => (int) ($leaveCounts['pending'] ?? 0),
            'leave_approved' => (int) ($leaveCounts['approved'] ?? 0),
            'leave_rejected' => (int) ($leaveCounts['rejected'] ?? 0),
        ];

        // 5 pendaftar terbaru yang menunggu verifikasi
        $pendingRegistrations = User::employees()
            ->where('registration_status', User::STATUS_PENDING)
            ->latest()
            ->take(5)
            ->get();

        // 5 pengajuan cuti terbaru yang menunggu verifikasi
        $pendingLeaveRequests = LeaveRequest::with('user')
            ->pending()
            ->latest()
            ->take(5)
            ->get();

        // 5 pengumuman terbaru (semua status)
        $latestAnnouncements = Announcement::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'stats',
            'pendingRegistrations',
            'pendingLeaveRequests',
            'latestAnnouncements'
        ));
    }
}
