<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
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

        $stats = [
            'published_total' => Announcement::published()->count(),
            'new_this_week' => Announcement::published()
                ->where('published_at', '>=', now()->subDays(7))
                ->count(),
            'days_registered' => (int) floor(abs($user->created_at->diffInDays(now()))),
        ];

        return view('employee.dashboard', compact('user', 'announcements', 'stats'));
    }
}
