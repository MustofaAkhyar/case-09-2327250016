<?php

namespace App\Http\Requests;

use App\Models\LeaveRequest;
use Carbon\Carbon;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLeaveRequest extends FormRequest
{
    /**
     * Batas lama cuti (hari kalender, inklusif) per satu pengajuan.
     */
    public const MAX_DAYS = 5;

    public function authorize(): bool
    {
        // Akses sudah dibatasi middleware (auth, employee, approved).
        return true;
    }

    public function rules(): array
    {
        return [
            'leave_type' => ['required', Rule::in(array_keys(LeaveRequest::LEAVE_TYPES))],
            'start_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'end_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'reason' => ['required', 'string', 'min:10', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'leave_type.in' => 'Jenis cuti yang dipilih tidak valid.',
            'start_date.after_or_equal' => 'Tanggal mulai cuti tidak boleh sebelum hari ini.',
            'end_date.after_or_equal' => 'Tanggal selesai cuti tidak boleh sebelum tanggal mulai.',
        ];
    }

    /**
     * Validasi lanjutan: dijalankan setelah aturan dasar lolos.
     * Hanya berjalan jika kedua tanggal sudah valid.
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->hasAny(['start_date', 'end_date'])) {
                    return;
                }

                $start = Carbon::createFromFormat('Y-m-d', $this->input('start_date'))->startOfDay();
                $end = Carbon::createFromFormat('Y-m-d', $this->input('end_date'))->startOfDay();

                // 1. Lama cuti maksimal 5 hari per pengajuan (hari awal dan akhir dihitung)
                $days = (int) abs($start->diffInDays($end)) + 1;

                if ($days > self::MAX_DAYS) {
                    $validator->errors()->add(
                        'end_date',
                        'Lama cuti maksimal ' . self::MAX_DAYS . ' hari per pengajuan. '
                        . "Pengajuan Anda berdurasi {$days} hari."
                    );

                    return;
                }

                // 2. Periode tidak boleh bertabrakan dengan pengajuan lain
                //    milik karyawan yang sama (pending atau approved)
                $overlap = $this->user()
                    ->leaveRequests()
                    ->whereIn('status', ['pending', 'approved'])
                    ->whereDate('start_date', '<=', $end->toDateString())
                    ->whereDate('end_date', '>=', $start->toDateString())
                    ->exists();

                if ($overlap) {
                    $validator->errors()->add(
                        'start_date',
                        'Periode cuti bertabrakan dengan pengajuan lain yang masih menunggu atau sudah disetujui.'
                    );
                }
            },
        ];
    }
}
