<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AnnouncementRequest;
use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class AnnouncementController extends Controller
{
    /**
     * Daftar pengumuman dengan filter status dan pencarian judul.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status', 'semua');
        $search = trim((string) $request->query('q'));

        if (! in_array($status, ['semua', 'published', 'draft'], true)) {
            $status = 'semua';
        }

        $announcements = Announcement::with('creator')
            ->when($status !== 'semua', fn ($query) => $query->where('status', $status))
            ->when($search !== '', fn ($query) => $query->where('title', 'like', "%{$search}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $counts = Announcement::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.announcements.index', compact('announcements', 'counts', 'status', 'search'));
    }

    /**
     * Form tambah pengumuman.
     */
    public function create(): View
    {
        return view('admin.announcements.create', [
            'announcement' => new Announcement(),
        ]);
    }

    /**
     * Menyimpan pengumuman baru.
     */
    public function store(AnnouncementRequest $request): RedirectResponse
    {
        $data = $request->safe()->only(['title', 'content', 'video_url', 'status']);

        // Tanggal publikasi terisi saat langsung dipublikasikan
        $data['published_at'] = $data['status'] === Announcement::STATUS_PUBLISHED ? now() : null;

        $storedImage = null;

        try {
            if ($request->hasFile('image')) {
                $storedImage = $request->file('image')->store('announcements', 'public');
                $data['image'] = $storedImage;
            }

            // Lewat relasi, kolom created_by terisi otomatis dengan id admin
            $request->user()->announcements()->create($data);
        } catch (Throwable $e) {
            report($e);
            $this->deleteImage($storedImage); // bersihkan file yang sudah terlanjur tersimpan

            return back()->withInput()
                ->with('error', 'Terjadi masalah pada aplikasi saat menyimpan pengumuman. Silakan coba lagi.');
        }

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    /**
     * Detail (pratinjau) pengumuman.
     */
    public function show(Announcement $announcement): View
    {
        return view('admin.announcements.show', compact('announcement'));
    }

    /**
     * Form ubah pengumuman.
     */
    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.edit', compact('announcement'));
    }

    /**
     * Menyimpan perubahan pengumuman.
     */
    public function update(AnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $data = $request->safe()->only(['title', 'content', 'video_url', 'status']);

        // Tanggal publikasi: dipertahankan jika sudah ada, dikosongkan jika kembali ke draft
        $data['published_at'] = $data['status'] === Announcement::STATUS_PUBLISHED
            ? ($announcement->published_at ?? now())
            : null;

        $oldImage = $announcement->image;
        $newImage = null;

        try {
            if ($request->hasFile('image')) {
                $newImage = $request->file('image')->store('announcements', 'public');
                $data['image'] = $newImage;
            } elseif ($request->boolean('remove_image')) {
                $data['image'] = null;
            }

            $announcement->update($data);
        } catch (Throwable $e) {
            report($e);
            $this->deleteImage($newImage); // gambar lama tetap aman

            return back()->withInput()
                ->with('error', 'Terjadi masalah pada aplikasi saat mengubah pengumuman. Silakan coba lagi.');
        }

        // Setelah data berhasil tersimpan, baru hapus file gambar lama bila diganti atau dihapus
        if (array_key_exists('image', $data)) {
            $this->deleteImage($oldImage);
        }

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil diubah.');
    }

    /**
     * Menghapus pengumuman beserta file gambarnya.
     */
    public function destroy(Announcement $announcement): RedirectResponse
    {
        $image = $announcement->image;

        try {
            $announcement->delete();
        } catch (Throwable $e) {
            report($e);

            return redirect()->route('admin.announcements.index')
                ->with('error', 'Terjadi masalah pada aplikasi saat menghapus pengumuman. Silakan coba lagi.');
        }

        $this->deleteImage($image);

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }

    /**
     * Menghapus file gambar dari penyimpanan publik bila ada.
     */
    private function deleteImage(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
