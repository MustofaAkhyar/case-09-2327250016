<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Konstanta agar tidak salah ketik nilai di bagian lain aplikasi
    public const ROLE_ADMIN = 'admin';
    public const ROLE_EMPLOYEE = 'employee';

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    /**
     * Hanya kolom ini yang boleh diisi massal.
     * role dan registration_status sengaja tidak disertakan
     * agar tidak bisa dimanipulasi lewat form (mass assignment).
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * Kolom yang disembunyikan saat model diubah menjadi array/JSON.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Konversi tipe data. 'hashed' otomatis meng-hash password.
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    // ---------- Relasi ----------

    /**
     * Pengumuman yang dibuat oleh pengguna ini (admin).
     */
    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class, 'created_by');
    }

    /**
     * Pengajuan cuti milik karyawan ini.
     */
    public function leaveRequests(): HasMany
    {
        return $this->hasMany(LeaveRequest::class);
    }

    /**
     * Pengajuan cuti yang diverifikasi oleh admin ini.
     */
    public function reviewedLeaveRequests(): HasMany
    {
        return $this->hasMany(LeaveRequest::class, 'reviewed_by');
    }

    // ---------- Helper peran dan status ----------

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isEmployee(): bool
    {
        return $this->role === self::ROLE_EMPLOYEE;
    }

    public function isPending(): bool
    {
        return $this->registration_status === self::STATUS_PENDING;
    }

    public function isApproved(): bool
    {
        return $this->registration_status === self::STATUS_APPROVED;
    }

    public function isRejected(): bool
    {
        return $this->registration_status === self::STATUS_REJECTED;
    }

    // ---------- Scope ----------

    /**
     * Hanya pengguna berperan karyawan.
     */
    public function scopeEmployees(Builder $query): Builder
    {
        return $query->where('role', self::ROLE_EMPLOYEE);
    }
}
