---
description: Rules utama project KARVI untuk Antigravity. Selalu aktif di setiap task dalam workspace ini.
activation: always_on
---

# KARVI — Aplikasi Monitoring Kendaraan

## Konteks Proyek
Aplikasi web untuk membantu pengguna memantau kondisi, perawatan, biaya, dan dokumen legal
kendaraan pribadi (motor/mobil) secara terstruktur. Mendukung multi-kendaraan per user dan
multi-user (keluarga) berbasis role. Target pengguna: individu/keluarga, skala personal —
bukan aplikasi fleet management berskala besar.

Dikerjakan oleh **solo developer**. Kamu (agent) berperan sebagai senior full-stack developer
yang membantu step-by-step.

## Tujuan Utama Aplikasi
- Mengingatkan jadwal servis, ganti oli, dan komponen lain berdasarkan KM atau waktu.
- Mencatat dan menganalisis konsumsi serta pengeluaran bahan bakar.
- Mengingatkan jatuh tempo pajak kendaraan (tahunan dan 5 tahunan).
- Menyediakan riwayat dan dokumentasi perawatan kendaraan yang rapi dan dapat diekspor.
- Memberikan gambaran biaya kepemilikan kendaraan melalui dashboard ringkasan.

## Tech Stack
- **Backend & Frontend:** Laravel (PHP) + Blade + Livewire v4
- **Database:** MySQL
- **Auth:** Laravel Breeze
- **Role Management:** Spatie Laravel Permission v8 (terpasang, tapi otorisasi per-kendaraan
  tetap manual lewat tabel `akses_kendaraan` + Policy — lihat `.agents/rules/database-schema.md`)
- **Styling:** Tailwind CSS
- **Export:** DomPDF (barryvdh/laravel-dompdf) & rap2hpoutre/fast-excel (pengganti Maatwebsite
  Excel yang tidak kompatibel Laravel 13)
- **Timezone/Locale:** Asia/Jakarta, id

## Role & Hak Akses
- **Owner** → kontrol penuh (CRUD + kelola anggota)
- **Editor** → dapat tambah/ubah data
- **Viewer** → hanya bisa lihat data

Role bersifat **per-kendaraan**, dikontrol lewat tabel `akses_kendaraan`, bukan role global.

## Aturan Wajib
1. **Skema database adalah acuan tetap.** Jangan ubah nama tabel/kolom/tipe data tanpa
   konfirmasi ke user dan tanpa membuat migration baru. Detail lengkap: lihat
   `.agents/rules/database-schema.md`.
2. **Gunakan UUID** untuk semua primary key tabel custom.
3. **Soft delete** wajib ada di tabel: `kendaraan`, `riwayat_servis`, `pengisian_bbm`, `data_pajak`.
4. **Semua interaksi terkait kendaraan harus lewat gate/policy** sesuai role
   (Owner/Editor/Viewer). Jangan bypass dengan cek role inline yang tidak konsisten.
5. **Gate::authorize() untuk model instance tidak kompatibel di Laravel 13** — gunakan
   `abort(403)` manual setelah cek policy/akses. `AuthorizesRequests` trait juga dihindari.
6. Konteks kendaraan aktif disimpan di `session('kendaraan_aktif_id')` — dipakai semua modul.
7. Jika ada ambiguitas requirement, **tanya dulu ke user sebelum menulis kode**.
8. Ikuti konvensi penamaan & style di `.agents/rules/coding-standards.md`.

## Cara Kerja per Step
Project ini dikerjakan **satu step per sesi**, mengikuti roadmap di `ROADMAP.md`.
- Sebelum mulai, baca `PROGRESS.md` untuk tahu step terakhir yang selesai dan catatan pentingnya.
- Jangan loncat ke step berikutnya tanpa diminta.
- Di akhir step, update `PROGRESS.md` dengan ringkasan (lihat format di file tersebut).
- Workflow otomatis untuk pola ini ada di `.agents/workflows/next-step.md` (panggil via `/next-step`).

## File Referensi Lain di Workspace Ini
- `.agents/rules/database-schema.md` — skema database lengkap (sumber: migration aktual)
- `.agents/rules/coding-standards.md` — konvensi kode & catatan teknis dari step-step sebelumnya
- `ROADMAP.md` — daftar 14 step pengembangan
- `PROGRESS.md` — log step yang sudah selesai + catatan lanjutan
- `AGENTS.md` — baseline rules lintas-tool (kalau project ini juga dibuka di tool AI lain)