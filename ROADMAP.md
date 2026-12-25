# ROADMAP — KARVI (Monitoring Kendaraan)

Setiap step dikerjakan satu per sesi. Detail instruksi per step ada di bawah;
status & catatan penyelesaian dicatat di `PROGRESS.md`.

- [x] **STEP 1** — Setup Project & Konfigurasi Awal
- [x] **STEP 2** — Database Migration
- [x] **STEP 3** — Autentikasi & Profil Pengguna
- [x] **STEP 4** — Modul Kendaraan (CRUD + Multi-Kendaraan)
- [x] **STEP 5** — Manajemen Akses & Role (Spatie)
- [x] **STEP 6** — Modul Servis & Maintenance
- [x] **STEP 7** — Modul Bahan Bakar (BBM)
- [x] **STEP 8** — Modul Pajak Kendaraan
- [x] **STEP 9** — Jurnal Kondisi Kendaraan
- [x] **STEP 10** — Notifikasi & Scheduled Task
- [x] **STEP 11** — Dashboard & Pelaporan
- [x] **STEP 12** — Export PDF & Excel
- [x] **STEP 13** — Log Aktivitas
- [x] **STEP 14** — Testing & Hardening

---

## Detail Step 6 — Modul Servis & Maintenance
1. CRUD Riwayat Servis (jenis servis, tanggal, odometer, biaya, bengkel) — terapkan gate.
2. Pengaturan Jadwal Servis per komponen (oli, aki, ban, filter udara, busi, rem): interval
   KM dan/atau bulan.
3. Estimasi umur komponen: hitung otomatis servis berikutnya dari
   `servis_terakhir + interval_km/bulan`.
4. Status indikator per komponen: Aman / Mendekati Jadwal / Sudah Lewat.
5. Input riwayat servis baru otomatis update `servis_terakhir` & `odometer_servis_terakhir`
   di `jadwal_servis`, dan `odometer_terakhir` di `kendaraan` (jika odometer servis lebih besar).

## Detail Step 7 — Modul Bahan Bakar (BBM)
1. Master Data Harga BBM: CRUD harga per liter per jenis BBM + tanggal berlaku, tampilkan riwayat.
2. Input Pengisian BBM: tanggal, jenis BBM, total harga, odometer. **Liter tidak diinput manual.**
3. Kalkulasi otomatis saat simpan: ambil `harga_per_liter` dari `harga_bbm` dengan
   `tanggal_berlaku` ≤ tanggal pengisian (terbaru), hitung `liter = total_harga ÷ harga_per_liter`,
   hitung `km_per_liter` dari selisih odometer dengan pengisian sebelumnya — **simpan kedua nilai
   ini ke kolom `liter` dan `km_per_liter`** (lihat catatan Δ di `database-schema.md`).
4. Riwayat pengisian BBM: tanggal, jenis, liter, total harga, odometer, km/liter.
5. Ringkasan pengeluaran BBM per bulan & tahun.
6. Perbandingan efisiensi bulan ini vs bulan lalu: Lebih Efisien / Kurang Efisien / Sama.

## Detail Step 8 — Modul Pajak Kendaraan
1. Input data pajak: jenis (Tahunan / 5 Tahunan), tanggal jatuh tempo, biaya (opsional).
2. Riwayat pajak yang sudah lewat.
3. Status pajak aktif per kendaraan: Aktif / Mendekati Jatuh Tempo / Sudah Lewat.
4. Tampilkan info pajak di dashboard kendaraan sebagai widget ringkas.
5. Boleh lebih dari satu data pajak per kendaraan (tahunan & 5 tahunan terpisah).

## Detail Step 9 — Jurnal Kondisi Kendaraan
1. Form tambah catatan jurnal: tanggal, odometer (opsional), isi catatan bebas.
2. Daftar jurnal per kendaraan, terbaru di atas.
3. Edit & hapus catatan sesuai role.
4. Tampilan mobile-friendly.

## Detail Step 10 — Notifikasi & Scheduled Task
1. Laravel Scheduled Command harian: cek `odometer_terakhir` & tanggal vs `jadwal_servis`;
   cek `data_pajak.tanggal_jatuh_tempo` vs hari ini.
2. Threshold servis: sisa KM ≤ 500 ATAU sisa waktu ≤ 7 hari.
3. Threshold pajak: jatuh tempo ≤ 30 hari.
4. Channel: Email (Laravel Notification) + in-app (database notification, tabel `notifications`
   sudah ada dan sudah di-custom uuid — lihat coding-standards.md).
5. Badge notifikasi di navbar.

## Detail Step 11 — Dashboard & Pelaporan
1. Widget ringkasan: total biaya servis bulan/tahun ini, total pengeluaran BBM bulan/tahun ini,
   status pajak, status komponen servis.
2. Grafik konsumsi BBM (km/liter per pengisian) — Chart.js atau Alpine.js + canvas.
3. Grafik pengeluaran bulanan (servis + BBM digabung).
4. Ringkasan komponen dengan estimasi servis berikutnya.
5. Responsif / mobile friendly.

## Detail Step 12 — Export PDF & Excel
1. Export Riwayat Servis → PDF & Excel (per kendaraan, filter range tanggal).
2. Export Riwayat BBM → PDF & Excel (per kendaraan, filter range tanggal).
3. PDF: template Blade + DomPDF, header nama kendaraan & plat nomor.
4. Excel: fast-excel (bukan Maatwebsite — lihat coding-standards.md).
5. Tombol export di halaman riwayat servis & riwayat BBM.

## Detail Step 13 — Log Aktivitas
1. Tabel `activity_logs`: id, user_id, kendaraan_id, aksi, deskripsi, created_at.
2. Catat otomatis pada: tambah/ubah/hapus servis, BBM, pajak, jurnal, perubahan akses anggota.
3. Halaman Log Aktivitas per kendaraan (hanya Owner).
4. Format: siapa, apa, kapan — mudah dibaca.

## Detail Step 14 — Testing & Hardening
1. Feature Test: registrasi & login, tambah/switch kendaraan, input servis + validasi role,
   input BBM + kalkulasi liter otomatis, undangan anggota keluarga.
2. Security hardening: semua route dilindungi `auth` middleware, gate/policy diterapkan di
   semua controller, validasi input server-side di semua form, batasan tipe/ukuran file upload.
3. Edge case: pengisian BBM pertama (km/liter tampil "-"), kendaraan tanpa jadwal servis
   (tidak kirim notifikasi), akses kendaraan bukan milik user → 403.