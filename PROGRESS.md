# PROGRESS — KARVI (Monitoring Kendaraan)

Status terakhir: **✅ SEMUA 14 STEP SELESAI — Proyek Karvio COMPLETE.**
File ini adalah pengganti histori chat panjang — baca dulu sebelum mulai kerja di step mana pun.

---

✅ STEP 1 SELESAI: Setup Project & Konfigurasi Awal

Yang sudah dikerjakan:
- Instalasi Laravel 13.16.1
- Konfigurasi .env (DB MySQL, APP_URL, timezone Asia/Jakarta, locale id)
- Konfigurasi config/app.php untuk timezone dan locale
- Instalasi Laravel Breeze (Blade + Alpine.js) — sudah include Tailwind CSS + Vite
- Instalasi Spatie Laravel Permission v8.0.0 + publish config + trait HasRoles di User model
- Instalasi Livewire v4.3.1 + direktif di layout
- Instalasi barryvdh/laravel-dompdf v3.1.2 + publish config
- Instalasi rap2hpoutre/fast-excel v5.7.0 (pengganti Maatwebsite Excel, tidak kompatibel Laravel 13)
- Aktivasi ext-zip di php.ini Laragon
- Menjalankan migration awal (tabel bawaan Laravel 13)

File yang dibuat/diubah:
- .env
- config/app.php
- app/Models/User.php (tambah trait HasRoles)
- resources/views/layouts/app.blade.php (tambah @livewireStyles & @livewireScripts)
- config/permission.php (di-publish Spatie)
- config/dompdf.php (di-publish DomPDF)
- database/migrations/0001_01_01_000000_create_users_table.php

Dependensi yang diinstal:
- laravel/breeze (dev)
- spatie/laravel-permission v8.0.0
- livewire/livewire v4.3.1
- barryvdh/laravel-dompdf v3.1.2
- rap2hpoutre/fast-excel v5.7.0
- openspout/openspout v4.32.0 (dependency fast-excel)
- ext-zip (diaktifkan manual di php.ini Laragon)

Catatan penting untuk step selanjutnya:
- Laravel 13 menggabungkan migration users + password_reset_tokens + sessions dalam satu file
- Maatwebsite Excel tidak kompatibel Laravel 13, diganti fast-excel — sintaks export disesuaikan di Step 12
- Spatie Permission v8.0.0 API bisa beda dari v5/v6 — perhatikan saat Step 5
- Pastikan ext-zip tetap aktif setelah restart Laragon

---

✅ STEP 2 SELESAI: Database Migration

Yang sudah dikerjakan:
- Semua 9 tabel custom berhasil dibuat via migration
- Tabel permission (Spatie) ikut termigrate otomatis
- Seeder HargaBbmSeeder berhasil (Pertalite, Pertamax, Solar)
- Seeder UserSeeder berhasil (1 user owner + 1 kendaraan + akses_kendaraan)
- Semua migration berstatus [1] Ran

File yang dibuat/diubah:
- database/migrations/*_create_*.php (kendaraan, akses_kendaraan, riwayat_servis,
  jadwal_servis, harga_bbm, pengisian_bbm, data_pajak, jurnal_kendaraan)
- database/seeders/DatabaseSeeder.php, HargaBbmSeeder.php, UserSeeder.php

Catatan penting untuk step selanjutnya:
- Nama tabel aktual: riwayat_servis dan jadwal_servis (bukan _service) — lihat coding-standards.md
- UUID di-generate via HasUuids trait, bukan Str::uuid() manual
- Kolom password tetap 'password' agar kompatibel Laravel Auth

> Update per file migration aktual (bukan rencana awal): skema lengkap sekarang ada di
> `.agents/rules/database-schema.md`, termasuk kolom tambahan yang muncul selama development
> (avatar, notif_email, is_banned/banned_at di users; foto di kendaraan;
> odometer_servis_terakhir di jadwal_servis; km_per_liter disimpan sebagai kolom di pengisian_bbm).

---

✅ STEP 3 SELESAI: Autentikasi & Profil Pengguna

Yang sudah dikerjakan:
- Modifikasi User model (HasUuids, fillable lengkap, relasi, accessor avatar_url)
- Modifikasi RegisteredUserController (tambah field nama, no_hp)
- Modifikasi view register.blade.php (tambah field nama, no_hp)
- ProfileController (edit profil, update, ubah password, hapus akun)
- View profile/edit.blade.php (form profil + password + hapus akun dalam satu halaman)
- Upload avatar ke storage/avatars dengan validasi tipe & ukuran, hapus avatar lama saat ganti
- Fitur lupa password sudah tersedia dari Breeze (tidak perlu modifikasi)
- Jalankan php artisan storage:link

File yang dibuat/diubah:
- app/Models/User.php
- app/Http/Controllers/Auth/RegisteredUserController.php
- app/Http/Controllers/ProfileController.php
- resources/views/auth/register.blade.php
- resources/views/profile/edit.blade.php
- routes/web.php
- public/images/default-avatar.png (ditambahkan manual)

Catatan penting untuk step selanjutnya:
- HasUuids trait auto-generate UUID saat create
- Kolom nama di users menggantikan name bawaan Breeze — pastikan tidak ada referensi $user->name
- Storage link harus aktif agar avatar bisa diakses via URL publik

---

✅ STEP 4 SELESAI: Modul Kendaraan (CRUD + Multi-Kendaraan)

Yang sudah dikerjakan:
- Model Kendaraan (HasUuids, SoftDeletes, relasi owner & aksesKendaraan, accessor foto_url)
- Model AksesKendaraan (HasUuids, relasi ke User & Kendaraan)
- KendaraanController lengkap (index, create, store, show, edit, update, destroy, updateOdometer)
- Auto-insert AKSES_KENDARAAN role Owner saat kendaraan baru dibuat
- Auto-set session kendaraan_aktif_id saat kendaraan pertama dibuat
- Soft delete kendaraan + hapus foto dari storage saat destroy
- Helper authorizeAkses() untuk validasi role per aksi (Owner/Editor/Viewer) — akan digantikan
  Policy resmi di Step 5
- Update odometer manual dengan validasi tidak boleh lebih kecil dari odometer saat ini
- Livewire SwitchKendaraan v4 compatible (public property $aktifKendaraan sebagai array)
- View kendaraan: index (grid card), create, edit, show (dengan menu modul placeholder)

File yang dibuat/diubah:
- app/Models/Kendaraan.php, app/Models/AksesKendaraan.php
- app/Http/Controllers/KendaraanController.php
- app/Livewire/SwitchKendaraan.php
- resources/views/livewire/switch-kendaraan.blade.php
- resources/views/kendaraan/{index,create,edit,show}.blade.php
- resources/views/layouts/navigation.blade.php
- routes/web.php

Yang BELUM dikerjakan (scope step ini):
- Gate/Policy formal → dibuat di Step 5
- Link menu modul di show.blade.php masih placeholder → diisi Step 6-9
- Tampilan UI masih default Breeze → dipoles setelah semua step selesai

Catatan penting untuk step selanjutnya:
- Livewire v4 tidak support computed property magic getter — gunakan public property + setter
- session('kendaraan_aktif_id') adalah konteks utama kendaraan aktif untuk semua modul Step 6-9

---

✅ STEP 5 SELESAI: Manajemen Akses & Role

Yang sudah dikerjakan:
- KendaraanPolicy: view, create, update, delete, manageMembers, updateOdometer
- Daftarkan KendaraanPolicy di AppServiceProvider via Gate::policy()
- Refactor KendaraanController: authorizeAkses() diganti cek manual via getAkses()
- AksesKendaraanController: index, store (undang), update (ganti role), destroy (cabut akses)
- Helper assertOwner() untuk validasi Owner
- Logic undangan: user sudah ada → langsung beri akses + notifikasi; belum ada → email log
- Notification UndanganKendaraan (channel: mail + database)
- Fix migration notifications: notifiable_id uuid agar kompatibel UUID
- View kendaraan/anggota.blade.php (undang, daftar anggota, update role, cabut akses)
- Tombol Kelola Anggota di kendaraan/show.blade.php (khusus Owner)
- MAIL_MAILER=log untuk development
- Semua 6 test manual berhasil (buka halaman, undang belum terdaftar, undang sudah terdaftar,
  update role, cabut akses, akses kendaraan orang lain → 403)

File yang dibuat/diubah:
- app/Policies/KendaraanPolicy.php
- app/Providers/AppServiceProvider.php
- app/Http/Controllers/KendaraanController.php, AksesKendaraanController.php
- app/Notifications/UndanganKendaraan.php
- resources/views/kendaraan/anggota.blade.php, show.blade.php
- routes/web.php
- database/migrations/*_create_notifications_table.php
- .env (MAIL_MAILER=log)

Yang BELUM dikerjakan (scope step ini):
- Tampilan notifikasi in-app di navbar → Step 10
- Email undangan sesungguhnya (SMTP) → Step 10

Catatan penting untuk step selanjutnya:
- Semua controller Step 6-9 pakai pola sama: cek akses manual via query akses_kendaraan
- session('kendaraan_aktif_id') = konteks kendaraan aktif di semua modul
- Migration notifications sudah difix — jangan rollback lagi
- Gate::authorize() tidak kompatibel Laravel 13 untuk model instance → abort(403) manual
- AuthorizesRequests trait tidak tersedia di Laravel 13, hindari penggunaannya

➡️ Step berikutnya: STEP 6 — Modul Servis & Maintenance

---

✅ STEP 6 SELESAI: Modul Servis & Maintenance

Yang sudah dikerjakan:
- Membuat model `RiwayatServis` (HasUuids, SoftDeletes) dan `JadwalServis` (HasUuids, helper kalkulasi status indikator komponen).
- Meng-update model `Kendaraan` dengan relasi `riwayatServis` dan `jadwalServis`.
- Membuat `ServisController` (CRUD Riwayat Servis, auto-update `kendaraan.odometer_terakhir`, sinkronisasi `jadwal_servis` otomatis).
- Membuat `JadwalServisController` (Pengaturan interval KM/Bulan per komponen, hapus jadwal komponen).
- Menambahkan route modul servis & jadwal servis di `routes/web.php` terlindungi middleware `auth`.
- Membuat views: `servis/index.blade.php` (tampilan indikator komponen, modal atur jadwal, tabel riwayat), `servis/create.blade.php`, `servis/edit.blade.php`.
- Menghubungkan menu "Riwayat Servis" di `kendaraan/show.blade.php` ke route `kendaraan.servis.index`.

File yang dibuat/diubah:
- app/Models/RiwayatServis.php
- app/Models/JadwalServis.php
- app/Models/Kendaraan.php
- app/Http/Controllers/ServisController.php
- app/Http/Controllers/JadwalServisController.php
- routes/web.php
- resources/views/servis/index.blade.php
- resources/views/servis/create.blade.php
- resources/views/servis/edit.blade.php
- resources/views/kendaraan/show.blade.php

Dependensi yang diinstal (jika ada):
- Tidak ada (menggunakan stack bawaan yang diinstal pada step sebelumnya).

Yang BELUM dikerjakan (scope step ini):
- Notifikasi otomatis (Email / In-app badge) saat servis mendekati/lewat → Step 10.
- Grafik & ringkasan pengeluaran servis bulanan di dashboard → Step 11.
- Export riwayat servis ke PDF & Excel → Step 12.

Catatan penting untuk step selanjutnya:
- `servis_terakhir` dan `odometer_servis_terakhir` di `jadwal_servis` otomatis ter-sync jika jenis servis yang diinput sama dengan `jenis_komponen`.
- Otorisasi di `ServisController` & `JadwalServisController` menggunakan query `akses_kendaraan` (Owner/Editor vs Viewer) + `abort(403)` manual.
- Konteks kendaraan di-update di session (`session(['kendaraan_aktif_id' => $kendaraan->id])`).

➡️ **Step berikutnya: STEP 7 — Modul Bahan Bakar (BBM)**

---

✅ STEP 7 SELESAI: Modul Bahan Bakar (BBM)

Yang sudah dikerjakan:
- Membuat model `HargaBbm` (HasUuids, master data harga BBM) dan `PengisianBbm` (HasUuids, SoftDeletes, kolom `liter` & `km_per_liter`).
- Menambahkan relasi `pengisianBbm()` pada model `Kendaraan`.
- Membuat `BbmController`:
  - CRUD pengisian BBM dengan otorisasi role per-kendaraan (Owner/Editor vs Viewer).
  - Auto-kalkulasi `liter = total_harga ÷ harga_per_liter`.
  - Auto-update `kendaraan.odometer_terakhir` jika odometer pengisian lebih tinggi.
  - Helper private `recalculateKmPerLiter()` untuk menghitung ulang efisiensi secara berurutan berdasarkan odometer setiap ada tambah/edit/hapus catatan.
  - Ringkasan metrik (Biaya BBM bulan ini, biaya tahun ini, total liter bulan ini, rata-rata km/l bulan ini) dan komparasi efisiensi bulan ini vs bulan lalu (*Lebih Efisien*, *Kurang Efisien*, *Sama*).
- Menambahkan route bertingkat modul BBM di `routes/web.php`.
- Membuat views BBM yang mengikuti aturan `DESIGN.md`:
  - Typography: Seluruh angka numerik (Rupiah, Odometer, Liter, KM/L, Tanggal, Plat Nomor) menggunakan `font-mono`.
  - Palet warna: Primary Navy (`#0B3478`), Success (`#1B8A4E`), Warning (`#E08A1E`), Danger (`#DC4B33`).
  - View `bbm/index.blade.php`, `bbm/create.blade.php`, `bbm/edit.blade.php`.
- Menghubungkan menu "Bahan Bakar" pada `kendaraan/show.blade.php`.

File yang dibuat/diubah:
- app/Models/HargaBbm.php
- app/Models/PengisianBbm.php
- app/Models/Kendaraan.php
- app/Http/Controllers/BbmController.php
- routes/web.php
- resources/views/bbm/index.blade.php
- resources/views/bbm/create.blade.php
- resources/views/bbm/edit.blade.php
- resources/views/kendaraan/show.blade.php

Dependensi yang diinstal (jika ada):
- Tidak ada.

Yang BELUM dikerjakan (scope step ini):
- Grafik tren konsumsi BBM bulanan → Step 11.
- Export riwayat BBM ke PDF & Excel → Step 12.

Catatan penting untuk step selanjutnya:
- Kolom `liter` dan `km_per_liter` di `pengisian_bbm` selalu tersimpan langsung di DB.
- `recalculateKmPerLiter()` otomatis dijalankan setiap mutasi data BBM agar urutan efisiensi selalu konsisten.
- Semua kode dan fungsi dilengkapi komentar penjelas sesuai aturan pengembangan `AGENTS.md`.

➡️ **Step berikutnya: STEP 8 — Modul Pajak Kendaraan**

---

✅ STEP 8 SELESAI: Modul Pajak Kendaraan

Yang sudah dikerjakan:
- Membuat model `DataPajak` (HasUuids, SoftDeletes, accessor status indikator `Aktif`, `Mendekati Jatuh Tempo`, dan `Sudah Lewat`).
- Menambahkan relasi `dataPajak()` pada model `Kendaraan`.
- Membuat `PajakController`:
  - CRUD kewajiban pajak kendaraan (Pajak Tahunan & 5 Tahunan) dengan otorisasi per-kendaraan.
  - Ringkasan status pajak aktif terbaru per jenis pajak.
- Menambahkan 6 route modul Pajak Kendaraan pada `routes/web.php`.
- Membuat views Pajak yang sesuai dengan `DESIGN.md`:
  - Typography: Seluruh tanggal jatuh tempo, nominal Rupiah, sisa hari, dan plat nomor menggunakan `font-mono`.
  - Warna indikator: Success (`#1B8A4E` - Aktif), Warning (`#E08A1E` - Mendekati Jatuh Tempo), Danger (`#DC4B33` - Sudah Lewat).
  - Views: `pajak/index.blade.php`, `pajak/create.blade.php`, `pajak/edit.blade.php`.
- Menghubungkan menu "Pajak" pada `kendaraan/show.blade.php`.

File yang dibuat/diubah:
- app/Models/DataPajak.php
- app/Models/Kendaraan.php
- app/Http/Controllers/PajakController.php
- routes/web.php
- resources/views/pajak/index.blade.php
- resources/views/pajak/create.blade.php
- resources/views/pajak/edit.blade.php
- resources/views/kendaraan/show.blade.php

Dependensi yang diinstal (jika ada):
- Tidak ada.

Yang BELUM dikerjakan (scope step ini):
- Notifikasi pengingat otomatis (Email / Scheduled Task harian) untuk jatuh tempo pajak ≤ 30 hari → Step 10.
- Widget status pajak gabungan di dashboard utama → Step 11.

Catatan penting untuk step selanjutnya:
- Satu kendaraan dapat memiliki beberapa data pajak aktif sekaligus (Tahunan dan 5 Tahunan).
- Seluruh method & class dilengkapi komentar sesuai aturan `AGENTS.md`.

➡️ **Step berikutnya: STEP 9 — Jurnal Kondisi Kendaraan**

---

✅ STEP 9 SELESAI: Jurnal Kondisi Kendaraan

Yang sudah dikerjakan:
- Membuat model `JurnalKendaraan` (HasUuids, tanpa SoftDeletes sesuai skema DB).
- Menambahkan relasi `jurnalKendaraan()` pada model `Kendaraan`.
- Membuat `JurnalKendaraanController`:
  - CRUD catatan jurnal kondisi fisik kendaraan dengan otorisasi role per-kendaraan (Owner/Editor vs Viewer).
  - Auto-update `kendaraan.odometer_terakhir` jika odometer pada catatan jurnal diisi dan lebih tinggi.
- Menambahkan 6 route modul Jurnal Kendaraan pada `routes/web.php`.
- Membuat views Jurnal yang sesuai dengan `DESIGN.md`:
  - Layout timeline card mobile-friendly.
  - Typography: Seluruh tanggal dan odometer menggunakan `font-mono`.
  - Views: `jurnal/index.blade.php`, `jurnal/create.blade.php`, `jurnal/edit.blade.php`.
- Menghubungkan menu "Jurnal" pada `kendaraan/show.blade.php`.

File yang dibuat/diubah:
- app/Models/JurnalKendaraan.php
- app/Models/Kendaraan.php
- app/Http/Controllers/JurnalKendaraanController.php
- routes/web.php
- resources/views/jurnal/index.blade.php
- resources/views/jurnal/create.blade.php
- resources/views/jurnal/edit.blade.php
- resources/views/kendaraan/show.blade.php

Dependensi yang diinstal (jika ada):
- Tidak ada.

Yang BELUM dikerjakan (scope step ini):
- Pencatatan log aktivitas otomatis saat tambah/edit/hapus jurnal → Step 13.

Catatan penting untuk step selanjutnya:
- `jurnal_kendaraan` tidak menggunakan soft delete per skema database.
- Seluruh kode dan fungsi dilengkapi komentar penjelas sesuai aturan `AGENTS.md`.

➡️ **Step berikutnya: STEP 10 — Notifikasi & Scheduled Task**

---

✅ STEP 10 SELESAI: Notifikasi & Scheduled Task

Yang sudah dikerjakan:
- Membuat class `PengingatServisNotification` dan `PengingatPajakNotification` (channel Mail + In-App Database).
- Membuat Artisan Command `karvi:cek-pengingat` (`app/Console/Commands/CekPengingatKendaraan.php`) yang mengecek threshold servis (sisa KM ≤ 500 / sisa hari ≤ 7) dan threshold pajak (jatuh tempo ≤ 30 hari), dilengkapi fitur anti-spam notifikasi berulang.
- Mendaftarkan schedule harian `karvi:cek-pengingat` setiap pukul 07:00 WIB pada `routes/console.php`.
- Membuat `NotificationController` (penyajian in-app notification center, tandai dibaca per notifikasi, dan tandai semua dibaca).
- Menambahkan route notifikasi pada `routes/web.php`.
- Membuat view pusat notifikasi [`notifications/index.blade.php`](file:///c:/laragon/www/Karvio/karvio/resources/views/notifications/index.blade.php) dengan styling flat & clean sesuai `DESIGN.md`.
- Menambahkan ikon lonceng 🔔 dan badge angka notifikasi belum dibaca pada navbar ([`layouts/navigation.blade.php`](file:///c:/laragon/www/Karvio/karvio/resources/views/layouts/navigation.blade.php)) untuk desktop & mobile.

File yang dibuat/diubah:
- app/Notifications/PengingatServisNotification.php
- app/Notifications/PengingatPajakNotification.php
- app/Console/Commands/CekPengingatKendaraan.php
- app/Http/Controllers/NotificationController.php
- routes/console.php
- routes/web.php
- resources/views/notifications/index.blade.php
- resources/views/layouts/navigation.blade.php

Dependensi yang diinstal (jika ada):
- Tidak ada.

Yang BELUM dikerjakan (scope step ini):
- Visualisasi grafik widget notifikasi di dashboard utama → Step 11.

Catatan penting untuk step selanjutnya:
- Tabel `notifications` menggunakan kolom morph PK UUID `notifiable_id` (sesuai penyesuaian di Step 5).
- Command `php artisan karvi:cek-pengingat` dapat dijalankan kapan saja secara manual maupun via cron server.
- Seluruh method & class dilengkapi komentar sesuai aturan `AGENTS.md`.

➡️ **Step berikutnya: STEP 11 — Dashboard & Pelaporan**

---

✅ STEP 11 SELESAI: Dashboard & Pelaporan

Yang sudah dikerjakan:
- Membuat `DashboardController` (`app/Http/Controllers/DashboardController.php`) yang menghitung metrik ringkasan Servis, BBM, Pajak, total biaya gabungan (bulan/tahun ini), efisiensi rata-rata BBM, serta memproses dataset untuk 2 grafik Chart.js dan 5 transaksi/aktivitas terbaru.
- Meng-update route `/dashboard` pada `routes/web.php` mengarahkan ke `DashboardController@index`.
- Merombak total view [`resources/views/dashboard.blade.php`](file:///c:/laragon/www/Karvio/karvio/resources/views/dashboard.blade.php) sesuai aturan visual `DESIGN.md`:
  - Kartu kendaraan aktif (Foto, Merk/Model, Plat nomor `font-mono`, Odometer `font-mono`).
  - Grid 4 Kartu Metrik Ringkasan (Pengeluaran Bulan Ini, Pengeluaran Tahun Ini, Efisiensi Rata-rata BBM, Status Kesehatan Komponen).
  - 2 Grafik Interaktif Chart.js:
    1. Line Chart **Tren Konsumsi BBM (KM/Liter)**
    2. Stacked Bar Chart **Pengeluaran Bulanan (Servis & BBM)** dalam 6 bulan terakhir.
  - Grid 3 Widget Ringkasan: Status Pajak (Tahunan & 5-Tahunan), Status Komponen Servis, dan Transaksi/Aktivitas Terbaru.
  - Typography: Seluruh Rupiah, Odometer, KM/L, Tanggal, dan Plat Nomor menggunakan `font-mono` (`JetBrains Mono`).

File yang dibuat/diubah:
- app/Http/Controllers/DashboardController.php
- routes/web.php
- resources/views/dashboard.blade.php

Dependensi yang diinstal (jika ada):
- Chart.js v4 via CDN (`cdn.jsdelivr.net/npm/chart.js`).

Yang BELUM dikerjakan (scope step ini):
- Export laporan ke PDF dan Excel → Step 12.

Catatan penting untuk step selanjutnya:
- Dashboard otomatis ter-sync dengan kendaraan aktif pada session (`session('kendaraan_aktif_id')`).
- Seluruh method & class dilengkapi komentar sesuai aturan `AGENTS.md`.

➡️ **Step berikutnya: STEP 12 — Export PDF & Excel**

---

✅ STEP 12 SELESAI: Export PDF & Excel

Yang sudah dikerjakan:
- Membuat `ExportController` (`app/Http/Controllers/ExportController.php`) untuk ekspor laporan riwayat servis dan BBM ke format PDF (DomPDF `barryvdh/laravel-dompdf`) dan Excel (FastExcel `rap2hpoutre/fast-excel`), mendukung filter rentang tanggal (`start_date` & `end_date`) dan otorisasi hak akses per-kendaraan.
- Membuat 2 template layout Blade PDF khusus cetak:
  - [`resources/views/exports/servis-pdf.blade.php`](file:///c:/laragon/www/Karvio/karvio/resources/views/exports/servis-pdf.blade.php) (Header Karvio, info kendaraan, ringkasan total biaya, tabel servis).
  - [`resources/views/exports/bbm-pdf.blade.php`](file:///c:/laragon/www/Karvio/karvio/resources/views/exports/bbm-pdf.blade.php) (Header Karvio, info kendaraan, ringkasan total biaya & liter, tabel BBM & efisiensi).
- Mendaftarkan 4 route ekspor pada `routes/web.php` (`export.servis.pdf`, `export.servis.excel`, `export.bbm.pdf`, `export.bbm.excel`).
- Menambahkan tombol "Export Laporan" & Modal Filter Tanggal pada modul Servis ([`servis/index.blade.php`](file:///c:/laragon/www/Karvio/karvio/resources/views/servis/index.blade.php)) dan BBM ([`bbm/index.blade.php`](file:///c:/laragon/www/Karvio/karvio/resources/views/bbm/index.blade.php)).

File yang dibuat/diubah:
- app/Http/Controllers/ExportController.php
- resources/views/exports/servis-pdf.blade.php
- resources/views/exports/bbm-pdf.blade.php
- routes/web.php
- resources/views/servis/index.blade.php
- resources/views/bbm/index.blade.php

Dependensi yang diinstal (jika ada):
- DomPDF (`barryvdh/laravel-dompdf`) & FastExcel (`rap2hpoutre/fast-excel`).

Yang BELUM dikerjakan (scope step ini):
- Audit log aktivitas ekspor dokumen → Step 13.

Catatan penting untuk step selanjutnya:
- FastExcel digunakan sebagai pengganti Maatwebsite Excel karena Maatwebsite Excel tidak kompatibel dengan Laravel 13.
- Seluruh method & class dilengkapi komentar sesuai aturan `AGENTS.md`.

➡️ **Step berikutnya: STEP 13 — Log Aktivitas**

---

✅ STEP 13 SELESAI: Log Aktivitas

Yang sudah dikerjakan:
- Membuat migration database `create_log_aktivitas_table` (`database/migrations/2026_08_02_120000_create_log_aktivitas_table.php`) dengan UUID Primary Key (`id`), foreign UUID `kendaraan_id` & `user_id`, serta menjalankan `php artisan migrate`.
- Membuat model [`LogAktivitas`](file:///c:/laragon/www/Karvio/karvio/app/Models/LogAktivitas.php) (`HasUuids`) dilengkapi helper static `LogAktivitas::catat(...)` untuk mencatat audit log dengan mudah.
- Menambahkan relasi `logAktivitas()` pada model [`Kendaraan`](file:///c:/laragon/www/Karvio/karvio/app/Models/Kendaraan.php).
- Mengintegrasikan pencatatan audit log otomatis pada controller modul:
  - `KendaraanController` (tambah & edit kendaraan)
  - `ServisController` (tambah, edit, & hapus servis)
  - `BbmController` (tambah, edit, & hapus pengisian BBM)
  - `PajakController` (tambah, edit, & hapus data pajak)
  - `JurnalKendaraanController` (tambah, edit, & hapus catatan jurnal)
- Membuat `LogAktivitasController` (`app/Http/Controllers/LogAktivitasController.php`) dengan otorisasi hak akses (minimal Owner/Editor) dan filter modul (`subjek_type`) serta rentang tanggal.
- Mendaftarkan route log aktivitas pada `routes/web.php` (`kendaraan.log-aktivitas.index`).
- Membuat view audit log [`log-aktivitas/index.blade.php`](file:///c:/laragon/www/Karvio/karvio/resources/views/log-aktivitas/index.blade.php) dengan timeline card, badge aksi (tambah=hijau, edit=amber, hapus=merah), dan timestamp `font-mono`.
- Menambahkan link menu "Log Aktivitas" pada [`kendaraan/show.blade.php`](file:///c:/laragon/www/Karvio/karvio/resources/views/kendaraan/show.blade.php).

File yang dibuat/diubah:
- database/migrations/2026_08_02_120000_create_log_aktivitas_table.php
- app/Models/LogAktivitas.php
- app/Models/Kendaraan.php
- app/Http/Controllers/LogAktivitasController.php
- app/Http/Controllers/KendaraanController.php
- app/Http/Controllers/ServisController.php
- app/Http/Controllers/BbmController.php
- app/Http/Controllers/PajakController.php
- app/Http/Controllers/JurnalKendaraanController.php
- routes/web.php
- resources/views/log-aktivitas/index.blade.php
- resources/views/kendaraan/show.blade.php

Dependensi yang diinstal (jika ada):
- Tidak ada.

Yang BELUM dikerjakan (scope step ini):
- Pengujian akhir & pembersihan kode (Hardening) → Step 14.

Catatan penting untuk step selanjutnya:
- Log aktivitas tercatat secara otomatis pada setiap mutasi data di seluruh modul kendaraan.
- Seluruh method & class dilengkapi komentar sesuai aturan `AGENTS.md`.

➡️ **Step berikutnya: STEP 14 — Testing & Hardening**

---

✅ STEP 14 SELESAI: Testing & Hardening

Yang sudah dikerjakan:
- Memperbaiki `UserFactory.php`: ganti field `name` → `nama` agar factory kompatibel dengan skema Karvio.
- Memperbaiki `RegistrationTest.php`: ganti field `name` → `nama` pada form POST register.
- Memperbaiki `ProfileTest.php`: ganti field `name` → `nama` pada form PATCH profile update.
- Memperbaiki `update-profile-information-form.blade.php`: ganti label & input field dari `name` ke `nama`.
- Memperbaiki `User::isBanned()`: ubah return `$this->is_banned` menjadi `(bool) $this->is_banned` agar null-safe.
- Menambahkan `is_banned` dan `banned_at` ke `$fillable` dan `$casts` di `User.php`.
- Menghapus `->after()` pada migration `add_superadmin_support` agar kompatibel dengan SQLite in-memory test.
- Membuat 6 Feature Test suite baru untuk modul utama Karvio:
  - `KendaraanTest`: Registrasi kendaraan & otorisasi 403.
  - `ServisTest`: Pencatatan servis, update odometer, otorisasi Viewer 403.
  - `BbmTest`: Pencatatan BBM, kalkulasi liter, otorisasi Viewer 403.
  - `PajakTest`: Pencatatan pajak Tahunan & 5-Tahunan, otorisasi Viewer 403.
  - `JurnalTest`: Pencatatan jurnal kondisi fisik kendaraan.
  - `LogAktivitasTest`: Otomatisasi pencatatan audit log.
- Hasil akhir `php artisan test`: **35/35 PASS** ✅

File yang dibuat/diubah:
- database/factories/UserFactory.php
- database/migrations/2026_06_22_220559_add_superadmin_support.php
- app/Models/User.php
- tests/Feature/Auth/RegistrationTest.php
- tests/Feature/ProfileTest.php
- tests/Feature/KendaraanTest.php
- tests/Feature/ServisTest.php
- tests/Feature/BbmTest.php
- tests/Feature/PajakTest.php
- tests/Feature/JurnalTest.php
- tests/Feature/LogAktivitasTest.php
- resources/views/profile/partials/update-profile-information-form.blade.php

Dependensi yang diinstal (jika ada):
- Tidak ada.

Yang BELUM dikerjakan (scope step ini):
- Tidak ada — seluruh 14 step roadmap Karvio telah selesai dikerjakan.

Catatan penting:
- Seluruh test suite berjalan via SQLite in-memory (`:memory:`). Perbaikan migrasi `->after()` penting untuk menjaga kompatibilitas lintas database.
- Kolom `is_banned` kini null-safe (`(bool)` cast) sehingga aman dipakai di environment apapun.

🎉 **PROYEK KARVIO — SEMUA 14 STEP SELESAI!**