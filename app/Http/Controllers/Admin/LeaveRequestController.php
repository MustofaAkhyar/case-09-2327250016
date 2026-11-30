<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class LeaveRequestController extends Controller
{
    /**
     * Daftar pengajuan cuti seluruh karyawan dengan filter dan pencarian.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status', 'pending');
        $search = trim((string) $request->query('q'));
        $type = (string) $request->query('type');

        if (! in_array($status, ['pending', 'approved', 'rejected', 'semua'], true)) {
            $status = 'pending';
        }

        if (! array_key_exists($type, LeaveRequest::LEAVE_TYPES)) {
            $type = '';
        }

        $leaveRequests = LeaveRequest::with('user')
            ->when($status !== 'semua', fn ($query) => $query->where('status', $status))
            ->when($type !== '', fn ($query) => $query->where('leave_type', $type))
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('user', function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Jumlah pengajuan per status untuk label tab
        $counts = LeaveRequest::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $leaveTypes = LeaveRequest::LEAVE_TYPES;

        return view('admin.leave-requests.index', compact(
            'leaveRequests',
            'counts',
            'status',
            'search',
            'type',
            'leaveTypes'
        ));
    }

    /**
     * Detail pengajuan cuti beserta panel verifikasi.
     */
    public function show(LeaveRequest $leaveRequest): View
    {
        $leaveRequest->load(['user', 'reviewer']);

        // Pengajuan lain milik karyawan yang sama, sebagai bahan pertimbangan
        $otherRequests = LeaveRequest::where('user_id', $leaveRequest->user_id)
            ->whereKeyNot($leaveRequest->getKey())
            ->latest()
            ->take(5)
            ->get();

        return view('admin.leave-requests.show', compact('leaveRequest', 'otherRequests'));
    }

    /**
     * Menerima pengajuan cuti (catatan opsional).
     */
    public function approve(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        return $this->review(
            $request,
            $leaveRequest,
            LeaveRequest::STATUS_APPROVED,
            $validated['admin_note'] ?? null
        );
    }

    /**
     * Menolak pengajuan cuti (catatan wajib).
     */
    public function reject(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        $validated = $request->validate([
            'admin_note' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'admin_note.required' => 'Catatan penolakan wajib diisi.',
        ]);

        return $this->review(
            $request,
            $leaveRequest,
            LeaveRequest::STATUS_REJECTED,
            $validated['admin_note']
        );
    }

    /**
     * Menyimpan keputusan verifikasi.
     * Update hanya berlaku jika status masih pending, sehingga keputusan tidak bisa tertimpa.
     */
    private function review(
        Request $request,
        LeaveRequest $leaveRequest,
        string $status,
        ?string $note
    ): RedirectResponse {
        try {
            $updated = LeaveRequest::whereKey($leaveRequest->getKey())
                ->where('status', LeaveRequest::STATUS_PENDING)
                ->update([
                    'status' => $status,
                    'admin_note' => $note,
                    'reviewed_by' => $request->user()->id,
                    'reviewed_at' => now(),
                ]);
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()
                ->with('error', 'Terjadi masalah pada aplikasi saat menyimpan keputusan. Silakan coba lagi.');
        }

        if ($updated === 0) {
            return redirect()->route('admin.leave-requests.show', $leaveRequest)
                ->with('warning', 'Pengajuan ini sudah diverifikasi sebelumnya.');
        }

        $name = $leaveRequest->user->name;

        if ($status === LeaveRequest::STATUS_APPROVED) {
            return redirect()->route('admin.leave-requests.index')
                ->with('success', "Pengajuan cuti {$name} berhasil diterima.");
        }

        return redirect()->route('admin.leave-requests.index')
            ->with('warning', "Pengajuan cuti {$name} telah ditolak.");
    }
}
