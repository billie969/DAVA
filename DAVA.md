# DAVA — Ringkasan Perubahan & Mekanisme Sistem

## 1. Perubahan Terbaru
- **Konfigurasi & Storage**: Menambahkan `config/logging.php` dan `config/filesystems.php` yang sebelumnya hilang serta membuat symlink `public/storage` (`php artisan storage:link`).
- **Perbaikan Backend & Validasi**: Memperketat validasi di `AntemortemController` dan `PostmortemController` (`unique` nomor/kode, role PJ Medis `admin`/`petugas_forensik`, enum `jenis_dokumen`, file `mimes:jpg,jpeg,png,pdf`), mencegah pembuatan record dokumen tanpa file, memperbaiki `pelapor_id`, serta membersihkan dead check di `DashboardController` dan guard null di `AuthController`.
- **Sinkronisasi Data & Perbaikan UI**: Menghubungkan `RekonsiliasiController` ke `resources/views/rekonsiliasi/index.blade.php` (mengganti data statis), menghapus data dummy bawaan dan skrip duplikat pada form Antemortem/Postmortem, memperbaiki status enum & tautan detail di `portal-keluarga`, merapikan badge `audit-log`, dan mengganti kelas Tailwind v3 tidak valid (`w-4.5`/`w-5.5`).
- **Copywriting Standar DVI**: Menghapus label teknis (`DECIMAL`, `Aturan FK`, `SET NULL`/`RESTRICT`/`CASCADE`, `num_nonnulls`, `Dinamis Alpine.js`, `Laravel 10 • PostgreSQL 15`) dari tampilan dan pesan validasi, diganti dengan istilah DVI/medikolegal.
- **Bundling Aset Lokal (Vite)**: Menambahkan `tailwind.config.js` dan `postcss.config.js`, memindahkan CSS kustom ke `resources/css/app.css`, mendaftarkan `loginPage` di `resources/js/app.js`, serta mengganti CDN Tailwind & Alpine.js pada `layouts/app.blade.php` dan `auth/login.blade.php` menjadi `@vite(['resources/css/app.css', 'resources/js/app.js'])` (`npm run build` menghasilkan CSS 57.96 kB dan JS 109.72 kB).

---

## 2. Mekanisme Kerja Web DAVA

1. **Autentikasi Sesi & Pengalihan Peran (`AuthController`, `routes/web.php`)**
   - Login berbasis sesi (`Auth::attempt` + `$request->session()->regenerate()`).
   - Setelah login, `keluarga_pelapor` diarahkan ke `/portal-keluarga`, sedangkan peran dinas (`admin`, `petugas_forensik`, `petugas_administrasi`) diarahkan ke `/dashboard`.
   - Aktivitas `LOGIN`, `LOGIN_FAILED`, `LOGOUT`, `CREATE_*`, dan `ACCESS_DENIED` dicatat ke tabel `audit_logs` via `AuditLog::record()`.

2. **Otorisasi RBAC Berlapis (`RoleMiddleware`, `AuthServiceProvider`, Policies)**
   - **Admin (`admin`)**: Akses penuh ke seluruh modul termasuk `/admin/audit-log` (Gate `view-audit-log`).
   - **Petugas Administrasi (`petugas_administrasi`)**: Akses `/dashboard`, `/antemortem/create` (input laporan kehilangan & data antemortem), serta `/rekonsiliasi` (baca).
   - **Petugas Forensik (`petugas_forensik`)**: Akses `/dashboard`, `/postmortem/create` (registrasi jenazah & pemeriksaan autopsi/odontogram/DNA), serta `/rekonsiliasi`.
   - **Keluarga Pelapor (`keluarga_pelapor`)**: Hanya mengakses `/portal-keluarga` dan `/portal-keluarga/{id}` untuk laporan miliknya (`LaporanKehilanganPolicy::view` memeriksa `pelapor_id === user->id`). Akses ke rute terlarang ditolak dengan pencatatan `ACCESS_DENIED`.

3. **Alur Data DVI (Database 8 Tabel)**
   - **Intake Antemortem**: `AntemortemController@store` menyimpan `laporan_kehilangan` (`pelapor_id` `SET NULL` jika pelapor terhapus) -> `data_antemortem` (`CASCADE` dari laporan, `RESTRICT` ke PJ Medis) -> `dokumen_pendukung` (`storage/app/public/uploads/antemortem`).
   - **Intake Postmortem**: `PostmortemController@store` menyimpan `jenazah` -> `data_postmortem` (`CASCADE` dari jenazah, `RESTRICT` ke dokter forensik) -> `dokumen_pendukung` (`storage/app/public/uploads/postmortem`).
   - **Exclusive Arc Dokumen**: `dokumen_pendukung` memiliki kolom `data_antemortem_id` dan `data_postmortem_id` (pada PostgreSQL dijaga constraint `num_nonnulls(data_antemortem_id, data_postmortem_id) = 1`).
   - **Rekonsiliasi & Pemantauan**: `kecocokan_identifikasi` memadankan berkas AM dan PM beserta skor kecocokan (%) dan metode identifikasi; hasilnya tampil pada matriks `/rekonsiliasi` (filter pencarian, status, skor minimal, modal komparasi) dan timeline 4 tahap di `/portal-keluarga`.

---

## 3. Catatan Menjalankan Lokal
- **SQLite tanpa edit `php.ini`**: `php -d extension=pdo_sqlite -d extension=sqlite3 -S 127.0.0.1:8000 -t public` (atau aktifkan `pdo_sqlite` & `sqlite3` di Laragon agar `php artisan serve` langsung jalan).
- **PostgreSQL**: Ubah `.env` ke `DB_CONNECTION=pgsql` beserta kredensial PostgreSQL yang valid, lalu jalankan `php artisan migrate:fresh --seed`.
