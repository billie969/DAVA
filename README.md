# Sistem Informasi DAVA (Disaster Antemortem Victim Analysis)

Aplikasi Web Monolith berbasis **Laravel 10**, **PostgreSQL 15**, **Blade**, **Tailwind CSS**, dan **Alpine.js** untuk manajemen identifikasi korban bencana (*Disaster Victim Identification* - DVI) terintegrasi **Autentikasi Berbasis Sesi (Session Auth)** dan **Role-Based Access Control (RBAC)**.

---

## 🔐 1. Sistem Autentikasi & RBAC (4 Peran Pengguna)

Sistem menerapkan otorisasi berlapis menggunakan **Custom Middleware** (`RoleMiddleware`), **Laravel Policies**, dan **Gates**:

| No | Peran Pengguna (*Role*) | Hak Akses & Otoritas Modul | Akun Uji Coba (*Credentials*) |
|---|---|---|---|
| 1 | **`ADMIN`** | **Kontrol penuh**: Mengakses seluruh modul (Antemortem, Postmortem, Rekonsiliasi, Pengguna), serta memantau **Audit Log** sistem keamanan & jejak aktivitas pengguna. | `admin@dava.go.id` / `password123` |
| 2 | **`PETUGAS_FORENSIK`** | **Olah postmortem & verifikasi**: Registrasi jenazah, input antropometri/autopsi, odontogram kamar jenazah, dan verifikasi kecocokan rekonsiliasi sidang pleno DVI. Dilarang merubah laporan masyarakat. | `forensik@dava.go.id` / `password123` |
| 3 | **`PETUGAS_ADMINISTRASI`** | **Input antemortem & pelayanan**: Registrasi intake laporan kehilangan masyarakat, wawancara ciri khusus fisik keluarga korban, upload foto semasa hidup. Dilarang mengakses autopsi jenazah. | `administrasi@dava.go.id` / `password123` |
| 4 | **`KELUARGA_PELAPOR`** | **Pemantauan status mandiri**: Hanya dapat memantau progres status berkas korban yang diajukan oleh akunnya sendiri via *Portal Keluarga*. Terproteksi dari data autopsi korban lain. | `keluarga@dava.go.id` / `password123` |

### Mekanisme Perlindungan Rute:
1. **`RoleMiddleware` (`middleware('role:admin,petugas_forensik')`)**:
   - Memeriksa sesi login aktif (`auth()->check()`).
   - Memverifikasi apakah peran pengguna termasuk dalam parameter peran yang diizinkan.
   - Jika pengguna mencoba menerobos modul yang tidak diotorisasi (misal: keluarga pelapor mengakses autopsi postmortem), sistem secara otomatis mencatat insiden tersebut ke tabel `audit_logs` dengan status `ACCESS_DENIED` dan mengalihkan pengguna dengan pesan flash error *403 Forbidden*.
2. **Laravel Policies & Gates (`AuthServiceProvider`)**:
   - `LaporanKehilanganPolicy`: Menjamin aturan bahwa `keluarga_pelapor` hanya dapat melihat (`view`) laporan di mana `laporan->pelapor_id === user->id`.
   - `DataPostmortemPolicy`: Membatasi berkas autopsi hanya untuk `admin` dan `petugas_forensik`.
   - `KecocokanIdentifikasiPolicy`: Otorisasi verifikasi pleno eksklusif untuk tenaga medis forensik.
   - `Gate::define('view-audit-log')`: Akses eksklusif untuk `admin`.

---

## 🏛️ 2. Struktur Skema Basis Data (PostgreSQL 15)

Sistem terdiri dari 8 tabel berelasi:

```
[users] (ADMIN, FORENSIK, ADMINISTRASI, KELUARGA)
   │
   ├────── (SET NULL) ──────┐
   │                        ▼
   │               [laporan_kehilangan] (Intake Pelapor)
   │                        │
   │                   (CASCADE)
   │                        ▼
   ├────── (RESTRICT) ──► [data_antemortem] ◄──┐
   │                        │                  │
   │                   (CASCADE)           (CASCADE)
   │                        ▼                  │
   ├────── (RESTRICT) ──► [kecocokan_identifikasi]
   │                        ▲                  │
   │                   (CASCADE)           (CASCADE)
   │                        │                  ▼
   ├────── (RESTRICT) ──► [data_postmortem]  [dokumen_pendukung]
   │                        ▲               (CHECK num_nonnulls = 1)
   │                   (CASCADE)
   │                        │
   ├───────────────► [jenazah] (Temuan Lapangan)
   │
   └───────────────► [audit_logs] (Rekam Jejak Keamanan Admin)
```

### Aturan Integritas Referensial & Tipe Data:
1. **`RESTRICT` untuk Penanggung Jawab Medis:**
   - Diterapkan pada `penanggung_jawab_medis_id` di tabel `data_antemortem`, `data_postmortem`, dan `kecocokan_identifikasi`. Dokter forensik tidak dapat dihapus jika masih terkait visum/autopsi.
2. **`SET NULL` pada Pelaporan:**
   - Diterapkan pada `pelapor_id` di tabel `laporan_kehilangan`. Jika akun pelapor terhapus, laporan dan data antemortem korban tidak terhapus.
3. **`CASCADE` pada Data Turunan:**
   - Menghapus laporan kehilangan atau jenazah akan otomatis menghapus berkas turunan AM/PM dan dokumen pendukung terkait.
4. **Tipe Data `DECIMAL`:**
   - `tinggi_badan` dan `berat_badan` pada AM & PM (`DECIMAL(5,2)`).
   - `skor_kecocokan` pada `kecocokan_identifikasi` (`DECIMAL(5,2)`).
   - `file_size_kb` pada `dokumen_pendukung` (`DECIMAL(8,2)`).
5. **PostgreSQL 15 Exclusive Arc (`num_nonnulls`):**
   ```sql
   ALTER TABLE dokumen_pendukung 
   ADD CONSTRAINT chk_dokumen_pendukung_owner 
   CHECK (num_nonnulls(data_antemortem_id, data_postmortem_id) = 1);
   ```

---

## 🎨 3. Arsitektur Antarmuka (Web Monolith)

1. **Halaman Masuk Sesi (`resources/views/auth/login.blade.php`)**:
   - Dilengkapi tombol cepat satu klik untuk berpindah dan menguji ke-4 peran pengguna (*Role Switcher*).
   - Proteksi sesi aman, anti-session fixation (`$request->session()->regenerate()`), dan CSRF protection.
2. **Portal Mandiri Keluarga (`resources/views/portal-keluarga/index.blade.php`)**:
   - Pelacakan tahapan investigasi secara visual (Timeline progress: Laporan Diterima &rarr; Berkas Antemortem &rarr; Komparasi Forensik &rarr; Hasil Sidang Pleno DVI).
3. **Audit Log Administrator (`resources/views/admin/audit-log.blade.php`)**:
   - Filter rekam jejak aktivitas berdasarkan modul, aksi, tanggal, dan metadata payload JSON.
4. **Formulir Input Antemortem (`resources/views/antemortem/create.blade.php`)**:
   - Penambahan baris ciri khusus fisik dinamis dengan Alpine.js tanpa *reload*.
5. **Formulir Input Postmortem (`resources/views/postmortem/create.blade.php`)**:
   - Input antropometri forensik desimal dan penambahan temuan medis dinamis dengan Alpine.js.
6. **Matriks Rekonsiliasi (`resources/views/rekonsiliasi/index.blade.php`)**:
   - Pencarian live instan, slider skor kecocokan desimal, dan modal komparasi *side-by-side*.
7. **Komponen Flash Messages (`resources/views/components/flash-messages.blade.php`)**:
   - Banner notifikasi dismissible bertenaga Alpine.js untuk menampilkan pesan sukses dan daftar validasi server-side (`$errors->all()`).

---

## 🚀 4. Berkas yang Telah Diimplementasikan

| Modul | Berkas | Deskripsi |
|---|---|---|
| **Middleware & Kernel** | `app/Http/Middleware/RoleMiddleware.php` | Custom middleware RBAC 4 peran & auto audit log |
| | `app/Http/Kernel.php` | Registrasi alias `'role' => RoleMiddleware::class` |
| **Policies & Providers** | `app/Policies/LaporanKehilanganPolicy.php` | Otorisasi laporan & pemantauan mandiri keluarga |
| | `app/Policies/DataPostmortemPolicy.php` | Otorisasi eksklusif Petugas Forensik & Admin |
| | `app/Policies/KecocokanIdentifikasiPolicy.php` | Otorisasi verifikasi sidang pleno DVI |
| | `app/Providers/AuthServiceProvider.php` | Registrasi seluruh Policies & Gates |
| **Controllers** | `app/Http/Controllers/AuthController.php` | Login sesi, regenerasi token, pengalihan peran cerdas |
| | `app/Http/Controllers/AuditLogController.php` | Akses audit log eksklusif peran Admin |
| | `app/Http/Controllers/PortalKeluargaController.php` | Kontroler portal pemantauan mandiri keluarga |
| | `app/Http/Controllers/AntemortemController.php` | Input antemortem & audit log pencatatan |
| | `app/Http/Controllers/PostmortemController.php` | Input autopsi forensik & audit log pencatatan |
| | `app/Http/Controllers/RekonsiliasiController.php` | Matriks komparasi DVI |
| | `app/Http/Controllers/DashboardController.php` | Dashboard utama |
| **Models** | `app/Models/User.php` | Model User dengan konstanta peran, helper RBAC (`isAdmin`, dll.) |
| | `app/Models/AuditLog.php` | Model log audit dengan static method `AuditLog::record(...)` |
| | `app/Models/LaporanKehilangan.php` | Model Laporan Kehilangan |
| | `app/Models/Jenazah.php` | Model Jenazah lapangan |
| | `app/Models/DataAntemortem.php` | Model Antemortem |
| | `app/Models/DataPostmortem.php` | Model Postmortem |
| | `app/Models/KecocokanIdentifikasi.php` | Model Rekonsiliasi |
| | `app/Models/DokumenPendukung.php` | Model Dokumen Exclusive Arc |
| **Migrations** | `database/migrations/2024_01_01_000001_create_users_table.php` | Tabel user dengan 4 peran enum RBAC |
| | `database/migrations/2024_01_01_000008_create_audit_logs_table.php` | Tabel audit logs rekam jejak aktivitas |
| **Views** | `resources/views/auth/login.blade.php` | Tampilan login sesi + 1-click RBAC role picker |
| | `resources/views/admin/audit-log.blade.php` | Tampilan audit trail untuk Admin |
| | `resources/views/portal-keluarga/index.blade.php` | Tampilan portal mandiri keluarga pelapor |
| | `resources/views/layouts/app.blade.php` | Layout utama dengan navigasi adaptif peran |
| **Seeders** | `database/seeders/DavaTestingSeeder.php` | Seeder 4 pengguna peran, kasus DVI, & log awal |
| **Routes** | `routes/web.php` | Routing terproteksi middleware `role:...` dan `auth` |

---

## 🛠️ 5. Cara Menjalankan & Menguji RBAC

1. Jalankan migrasi dan seeder:
   ```bash
   php artisan migrate:fresh --seed
   ```
2. Jalankan server lokal:
   ```bash
   php artisan serve
   ```
3. Buka peramban di `http://127.0.0.1:8000/login`.
4. Gunakan fitur **Uji Coba Cepat 4 Peran Pengguna** pada halaman login:
   - Klik **ADMIN** &rarr; Masuk dengan kontrol penuh dan akses menu **Audit Log**.
   - Klik **FORENSIK** &rarr; Masuk langsung ke modul Postmortem & Rekonsiliasi (coba buka `/antemortem/create`, akses akan ditolak).
   - Klik **ADMINISTRASI** &rarr; Masuk ke modul Antemortem (coba buka `/postmortem/create`, akses akan ditolak).
   - Klik **KELUARGA** &rarr; Masuk ke Portal Keluarga untuk memantau status mandiri (coba buka modul dinas, akses akan diblokir ke `/portal-keluarga`).
