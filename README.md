# Ajukan Cutimu: Case 09 Pengajuan Cuti Karyawan

> Asesmen Kompetensi Pengembang Web (Web Developer) | LSP UMDP | Batch 8
> Asesor: Ahmad Farisi, M.Kom.

## Identitas Asesi

| | |
|---|---|
| Nama | Mustofa Akhyar |
| NPM | 2327250016 |
| Case | 09: Pengajuan Cuti Karyawan |

## Deskripsi Aplikasi

Ajukan Cutimu adalah aplikasi web untuk mengelola pendaftaran akun karyawan, pengumuman kepegawaian, dan pengajuan cuti. Pengajuan cuti yang selama ini dilakukan manual (formulir kertas atau pesan singkat) sulit dilacak dan rawan hilang. Aplikasi ini memusatkan prosesnya dalam satu sistem, mulai dari pengajuan, verifikasi, sampai karyawan melihat hasilnya.

**Tujuan aplikasi**

1. Menyediakan registrasi akun karyawan yang terverifikasi oleh admin.
2. Menyediakan media pengumuman kepegawaian (teks, gambar, dan video).
3. Menyediakan proses pengajuan dan verifikasi cuti yang tercatat dan transparan.
4. Menyediakan dashboard ringkasan untuk karyawan dan admin.

**Aktor**

- **Karyawan**: mendaftar, melihat status pendaftaran, mengajukan cuti, memantau status cuti, dan membaca pengumuman.
- **Admin**: memverifikasi pendaftaran, memverifikasi pengajuan cuti, dan mengelola pengumuman.

**Alur singkat**

1. Karyawan mendaftar, akun berstatus `pending`.
2. Admin menyetujui atau menolak pendaftaran (alasan wajib saat menolak).
3. Karyawan yang disetujui mengajukan cuti, status awal `pending`.
4. Admin menerima atau menolak pengajuan (catatan wajib saat menolak).
5. Karyawan melihat hasil dan catatan admin di Riwayat Cuti.

## Fitur Utama

**Karyawan**
- [x] Pendaftaran akun dan melihat status pendaftaran
- [x] Login dan logout
- [x] Mengajukan cuti (jenis cuti, tanggal mulai, tanggal selesai, alasan)
- [x] Melihat status pengajuan cuti, riwayat, dan catatan admin
- [x] Melihat pengumuman (teks, gambar, dan video)
- [x] Dashboard ringkasan cuti (total, menunggu, disetujui, ditolak, cuti terdekat)

**Admin**
- [x] Login dan logout
- [x] Verifikasi pendaftaran akun (terima/tolak)
- [x] Verifikasi pengajuan cuti (terima/tolak)
- [x] Kelola pengumuman (tambah, ubah, hapus) dengan gambar dan tautan video YouTube
- [x] Dashboard statistik karyawan, pengumuman, dan pengajuan cuti

> Aplikasi ini tidak memiliki fitur pembayaran, sehingga tidak ada konfirmasi atau verifikasi pembayaran.


## Spesifikasi Teknis

| Komponen | Versi / Keterangan |
|---|---|
| PHP | 8.2.12 |
| Laravel | 12 |
| Database | MySQL 10.4.32-MariaDB, 3 tabel utama (`users`, `announcements`, `leave_requests`) |
| Framework CSS | Bootstrap 5 (dengan Sass) |
| Library tambahan | Bootstrap Icons, Popper.js, Vite, Sass |
| Template engine | Laravel Blade |
| Lingkungan lokal | XAMPP (Windows), Node.js dan NPM |

## Struktur Database

Database: `lsp_cuti_karyawan`.

```mermaid
erDiagram
    users ||--o{ announcements : "created_by"
    users ||--o{ leave_requests : "user_id (pengaju)"
    users ||--o{ leave_requests : "reviewed_by (admin)"

    users {
        bigint id PK
        string name
        string email UK
        string password
        enum role "admin, employee"
        enum registration_status "pending, approved, rejected"
        text registration_note
        timestamp created_at
        timestamp updated_at
    }

    announcements {
        bigint id PK
        string title
        text content
        string image
        string video_url
        enum status "draft, published"
        timestamp published_at
        bigint created_by FK
    }

    leave_requests {
        bigint id PK
        bigint user_id FK
        string leave_type
        date start_date
        date end_date
        text reason
        enum status "pending, approved, rejected"
        text admin_note
        bigint reviewed_by FK
        timestamp reviewed_at
    }
```

| Tabel | Fungsi | Relasi |
|---|---|---|
| `users` | Akun admin dan karyawan beserta status pendaftaran | Satu user memiliki banyak pengumuman dan banyak pengajuan cuti |
| `announcements` | Pengumuman kepegawaian | `created_by` mengacu ke `users.id` (cascade) |
| `leave_requests` | Pengajuan cuti dan hasil verifikasinya | `user_id` ke karyawan pengaju (cascade). `reviewed_by` ke admin pemverifikasi (set null) |

## Instalasi

Prasyarat: PHP 8.2+, Composer 2, Node.js 20+, MySQL (XAMPP), dan Git.

```bash
git clone https://github.com/MustofaAkhyar/case-09-2327250016.git
cd case-09-2327250016
composer install
npm install
cp .env.example .env        # Windows PowerShell: copy .env.example .env
php artisan key:generate
# buat database lsp_cuti_karyawan di phpMyAdmin,
# lalu atur DB_DATABASE, DB_USERNAME, DB_PASSWORD di .env
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Untuk pengembangan, jalankan `npm run dev` di terminal kedua (menggantikan `npm run build`). Aplikasi dibuka di `http://localhost:8000`.

Mengulang database dari awal (semua data dihapus): `php artisan migrate:fresh --seed`.

## Akun Demo

Akun dibuat oleh seeder, hanya untuk pengujian.

| Role | Email | Password | Status |
|---|---|---|---|
| Admin | `admin@cuti.test` | `admin12345` | approved |
| Karyawan | `budi@cuti.test` | `karyawan123` | approved |
| Karyawan | `siti@cuti.test` | `karyawan123` | pending |
| Karyawan | `rudi@cuti.test` | `karyawan123` | rejected |

## Dependensi

**Composer**

| Package | Fungsi |
|---|---|
| `laravel/framework` ^12.0 | Framework utama (routing, Eloquent, validasi, otorisasi) |
| `laravel/tinker` | Konsol interaktif untuk pengembangan |

**NPM**

| Package | Fungsi |
|---|---|
| `bootstrap` | Framework CSS dan komponen UI (modal, offcanvas, alert) |
| `bootstrap-icons` | Ikon antarmuka |
| `@popperjs/core` | Dependensi komponen Bootstrap |
| `sass` | Kompilasi SCSS tema |
| `vite` dan `laravel-vite-plugin` | Bundling aset CSS dan JavaScript |

Versi pasti tercatat di `composer.lock` dan `package-lock.json`.

## Penggunaan AI

| Tools AI | Dipakai untuk | Link percakapan |
|---|---|---|
| Claude (Anthropic) | Pembuatan kode (migration, model, controller, view), debugging, dan penulisan dokumentasi | https://claude.ai/share/f2dde888-6486-4d59-9112-bc867a8f63bb |

## Screenshot

Simpan gambar di folder `docs/screenshots/`, lalu sesuaikan nama file di bawah.

| Halaman | Gambar |
|---|---|
| Login | ![Register](screenshots/login.png) |
| Register | ![Register](screenshots/register.png) |
| Dashboard Karyawan| ![Dashboard Karyawan](screenshots/dashboard-karyawan.png) |
| Form Pengajuan Cuti | ![Pengajuan Cuti](screenshots/pengajuan-cuti.png) |
| Riwayat Pengajuan Cuti | ![Riwayat Pengajuan Cuti](screenshots/riwayat-pengajuan-cuti.png) |
| Detail Riwayat Cuti | ![Detail Riwayat  Cuti](screenshots/detail-riwayat-cuti.png) |
| Pengumuman | ![Pengumuman](screenshots/pengumuman.png) |
| Detail Pengumuman | ![Detail Pengumuman](screenshots/detail-pengumuman.png) |
| Dashboard Admin | ![Dashboard Admin](screenshots/dashboard-admin.png) |
| Verifikasi Akun | ![Verifikasi Akun](screenshots/verifikasi-akun.png) |
| Verifikasi Pengajuan | ![Verifikasi Cuti](screenshots/verifikasi-pengajuan.png) |
| Kelola Pengumuman | ![Pengumuman](screenshots/kelola-pengumuman.png) |
| Tambah Pengumuman | ![Tambah Pengumuman](screenshots/tambah-pengumuman.png) |
