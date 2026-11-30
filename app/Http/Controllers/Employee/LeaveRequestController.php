<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLeaveRequest;
use App\Models\LeaveRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Throwable;

class LeaveRequestController extends Controller
{
    /**
     * Riwayat pengajuan cuti milik karyawan yang sedang login.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $status = $request->query('status', 'semua');

        if (! in_array($status, ['semua', 'pending', 'approved', 'rejected'], true)) {
            $status = 'semua';
        }

        // Selalu dimulai dari relasi milik user sendiri, sehingga data orang lain tidak mungkin terbaca
        $leaveRequests = $user->leaveRequests()
            ->when($status !== 'semua', fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $counts = $user->leaveRequests()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('employee.leave-requests.index', compact('leaveRequests', 'counts', 'status'));
    }

    /**
     * Formulir pengajuan cuti.
     */
    public function create(): View
    {
        return view('employee.leave-requests.create', [
            'leaveTypes' => LeaveRequest::LEAVE_TYPES,
        ]);
    }

    /**
     * Menyimpan pengajuan cuti dengan status pending.
     */
    public function store(StoreLeaveRequest $request): RedirectResponse
    {
        try {
            $leaveRequest = new LeaveRequest(
                $request->safe()->only(['leave_type', 'start_date', 'end_date', 'reason'])
            );

            // Kolom ini diisi oleh sistem, bukan dari input pengguna
            $leaveRequest->user_id = $request->user()->id;
            $leaveRequest->status = LeaveRequest::STATUS_PENDING;
            $leaveRequest->save();
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()
                ->with('error', 'Terjadi masalah pada aplikasi saat mengirim pengajuan. Silakan coba lagi.');
        }

        return redirect()->route('employee.leave-requests.show', $leaveRequest)
            ->with('success', 'Pengajuan cuti berhasil dikirim dan menunggu verifikasi admin.');
    }

    /**
     * Detail pengajuan cuti. Hanya pemiliknya yang boleh membuka (lihat LeaveRequestPolicy).
     */
    public function show(LeaveRequest $leaveRequest): View
    {
        Gate::authorize('view', $leaveRequest);

        $leaveRequest->load('reviewer');

        return view('employee.leave-requests.show', compact('leaveRequest'));
    }
}
