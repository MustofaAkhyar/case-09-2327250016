<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveRequest extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    /**
     * Daftar jenis cuti: kunci disimpan di database, nilai ditampilkan ke pengguna.
     */
    public const LEAVE_TYPES = [
        'annual' => 'Cuti Tahunan',
        'sick' => 'Cuti Sakit',
        'maternity' => 'Cuti Melahirkan',
        'important' => 'Cuti Alasan Penting',
        'other' => 'Cuti Lainnya',
    ];

    /**
     * Hanya kolom isian dari karyawan yang boleh diisi massal.
     * user_id, status, admin_note, reviewed_by, dan reviewed_at diatur oleh sistem.
     */
    protected $fillable = [
        'leave_type',
        'start_date',
        'end_date',
        'reason',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'reviewed_at' => 'datetime',
        ];
    }

    // ---------- Relasi ----------

    /**
     * Karyawan yang mengajukan cuti.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Admin yang memverifikasi pengajuan.
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    // ---------- Scope ----------

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    // ---------- Helper status ----------

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    // ---------- Accessor ----------

    /**
     * Nama jenis cuti yang mudah dibaca, misalnya "Cuti Tahunan".
     */
    public function getLeaveTypeLabelAttribute(): string
    {
        return self::LEAVE_TYPES[$this->leave_type] ?? $this->leave_type;
    }

    /**
     * Lama cuti dalam hari kalender (tanggal mulai dan selesai sama-sama dihitung).
     */
    public function getDurationDaysAttribute(): int
    {
        return (int) abs($this->start_date->diffInDays($this->end_date)) + 1;
    }
}
