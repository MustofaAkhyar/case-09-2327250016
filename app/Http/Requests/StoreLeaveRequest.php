<?php

namespace App\Http\Requests;

use App\Models\LeaveRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreLeaveRequest extends FormRequest
{
    /**
     * Otorisasi sudah dijaga oleh middleware pada route.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi.
     */
    public function rules(): array
    {
        return [
            'leave_type' => ['required', Rule::in(array_keys(LeaveRequest::LEAVE_TYPES))],
            'start_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'end_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'reason' => ['required', 'string', 'min:10', 'max:500'],
        ];
    }

    /**
     * Pesan error khusus.
     */
    public function messages(): array
    {
        return [
            'leave_type.in' => 'Jenis cuti yang dipilih tidak valid.',
            'start_date.date_format' => 'Format tanggal mulai tidak valid.',
            'start_date.after_or_equal' => 'Tanggal mulai tidak boleh sebelum hari ini.',
            'end_date.date_format' => 'Format tanggal selesai tidak valid.',
            'end_date.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'reason.min' => 'Alasan cuti minimal 10 karakter.',
            'reason.max' => 'Alasan cuti maksimal 500 karakter.',
        ];
    }

    /**
     * Validasi tambahan: periode cuti tidak boleh bertabrakan dengan
     * pengajuan lain milik karyawan yang sama (menunggu atau disetujui).
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            // Lewati jika tanggal sudah bermasalah
            if ($validator->errors()->hasAny(['start_date', 'end_date'])) {
                return;
            }

            $overlap = LeaveRequest::where('user_id', $this->user()->id)
                ->whereIn('status', [LeaveRequest::STATUS_PENDING, LeaveRequest::STATUS_APPROVED])
                ->whereDate('start_date', '<=', $this->input('end_date'))
                ->whereDate('end_date', '>=', $this->input('start_date'))
                ->exists();

            if ($overlap) {
                $validator->errors()->add(
                    'start_date',
                    'Tanggal cuti bertabrakan dengan pengajuan Anda yang masih menunggu atau sudah disetujui.'
                );
            }
        });
    }
}
