<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Mengisi data awal untuk development.
     */
    public function run(): void
    {
        // forceCreate dipakai karena role dan registration_status
        // tidak ada di $fillable (demi keamanan mass assignment).

        // ---------- Admin ----------
        $admin = User::forceCreate([
            'name' => 'Administrator HRD',
            'email' => 'admin@cuti.test',
            'password' => Hash::make('admin12345'),
            'role' => User::ROLE_ADMIN,
            'registration_status' => User::STATUS_APPROVED,
        ]);

        // ---------- Karyawan contoh ----------
        // 1. Sudah disetujui, bisa login ke dashboard
        User::forceCreate([
            'name' => 'Budi Santoso',
            'email' => 'budi@cuti.test',
            'password' => Hash::make('karyawan123'),
            'role' => User::ROLE_EMPLOYEE,
            'registration_status' => User::STATUS_APPROVED,
        ]);

        // 2. Masih menunggu verifikasi
        User::forceCreate([
            'name' => 'Siti Aminah',
            'email' => 'siti@cuti.test',
            'password' => Hash::make('karyawan123'),
            'role' => User::ROLE_EMPLOYEE,
            'registration_status' => User::STATUS_PENDING,
        ]);

        // 3. Ditolak beserta alasan
        User::forceCreate([
            'name' => 'Rudi Hartono',
            'email' => 'rudi@cuti.test',
            'password' => Hash::make('karyawan123'),
            'role' => User::ROLE_EMPLOYEE,
            'registration_status' => User::STATUS_REJECTED,
            'registration_note' => 'Data pendaftaran tidak sesuai dengan data kepegawaian.',
        ]);

        // ---------- Pengumuman contoh ----------
        // Lewat relasi, kolom created_by terisi otomatis dengan id admin
        $admin->announcements()->create([
            'title' => 'Selamat Datang di Sistem Pengajuan Cuti',
            'content' => 'Mulai sekarang pengajuan cuti karyawan dilakukan secara online melalui aplikasi ini. Pastikan akun Anda sudah diverifikasi oleh admin.',
            'status' => Announcement::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);

        $admin->announcements()->create([
            'title' => 'Ketentuan Pengajuan Cuti Tahunan',
            'content' => 'Pengajuan cuti tahunan diajukan paling lambat tiga hari kerja sebelum tanggal cuti dimulai.',
            'status' => Announcement::STATUS_PUBLISHED,
            'published_at' => now()->subDay(),
        ]);

        $admin->announcements()->create([
            'title' => 'Pengumuman Draft (Belum Tayang)',
            'content' => 'Pengumuman ini masih berstatus draft dan tidak tampil di dashboard karyawan.',
            'status' => Announcement::STATUS_DRAFT,
        ]);
    }
}
