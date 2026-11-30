<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    /**
     * Daftar pengumuman yang sudah dipublikasikan.
     */
    public function index(): View
    {
        $announcements = Announcement::published()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(9);

        return view('employee.announcements.index', compact('announcements'));
    }

    /**
     * Detail pengumuman. Pengumuman draft tidak boleh dilihat karyawan.
     */
    public function show(Announcement $announcement): View
    {
        abort_unless($announcement->status === Announcement::STATUS_PUBLISHED, 404);

        return view('employee.announcements.show', compact('announcement'));
    }
}
