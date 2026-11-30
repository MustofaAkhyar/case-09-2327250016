<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    /**
     * Daftar pendaftar dengan filter status dan pencarian.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status', 'pending');
        $search = trim((string) $request->query('q'));

        if (! in_array($status, ['pending', 'approved', 'rejected', 'semua'], true)) {
            $status = 'pending';
        }

        $registrations = User::employees()
            ->when($status !== 'semua', fn ($query) => $query->where('registration_status', $status))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Jumlah pendaftar per status untuk label tab
        $counts = User::employees()
            ->selectRaw('registration_status, COUNT(*) as total')
            ->groupBy('registration_status')
            ->pluck('total', 'registration_status');

        return view('admin.registrations.index', compact('registrations', 'counts', 'status', 'search'));
    }

    /**
     * Detail satu pendaftar.
     */
    public function show(User $user): View
    {
        $this->ensureEmployee($user);

        return view('admin.registrations.show', ['registration' => $user]);
    }

    /**
     * Menyetujui pendaftaran.
     */
    public function approve(User $user): RedirectResponse
    {
        $this->ensureEmployee($user);

        if (! $user->isPending()) {
            return redirect()->route('admin.registrations.show', $user)
                ->with('warning', 'Pendaftaran ini sudah diverifikasi sebelumnya.');
        }

        $user->registration_status = User::STATUS_APPROVED;
        $user->registration_note = null;
        $user->save();

        return redirect()->route('admin.registrations.index')
            ->with('success', 'Pendaftaran ' . $user->name . ' berhasil disetujui.');
    }

    /**
     * Menolak pendaftaran beserta alasannya.
     */
    public function reject(Request $request, User $user): RedirectResponse
    {
        $this->ensureEmployee($user);

        if (! $user->isPending()) {
            return redirect()->route('admin.registrations.show', $user)
                ->with('warning', 'Pendaftaran ini sudah diverifikasi sebelumnya.');
        }

        $validated = $request->validate([
            'registration_note' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        $user->registration_status = User::STATUS_REJECTED;
        $user->registration_note = $validated['registration_note'];
        $user->save();

        return redirect()->route('admin.registrations.index')
            ->with('success', 'Pendaftaran ' . $user->name . ' telah ditolak.');
    }

    /**
     * Halaman ini hanya untuk akun karyawan; akun admin tidak boleh diverifikasi.
     */
    private function ensureEmployee(User $user): void
    {
        abort_unless($user->isEmployee(), 404);
    }
}
