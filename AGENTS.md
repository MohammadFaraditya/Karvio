# AGENTS.md — KARVI (Monitoring Kendaraan)

Baseline rules lintas-tool (dibaca AI coding tool apa pun: Antigravity, Claude Code, Cursor, dll).
Aturan yang spesifik untuk Antigravity (activation mode, dsb) ada di `GEMINI.md`.

## Ringkasan Proyek
Aplikasi web monitoring kendaraan pribadi (motor/mobil): jadwal servis, konsumsi BBM, pajak
kendaraan, biaya kepemilikan. Multi-kendaraan, multi-user (keluarga) berbasis role
Owner/Editor/Viewer per kendaraan. Dikerjakan solo developer, skala personal/keluarga.

## Stack
Laravel + Blade + Livewire v4, MySQL, Laravel Breeze, Spatie Laravel Permission v8,
Tailwind CSS, DomPDF + fast-excel untuk export. Timezone Asia/Jakarta.

## Aturan Inti (berlaku di semua tool)
1. Skema database mengikuti `.agents/rules/database-schema.md` — jangan mengubah struktur
   tanpa migration baru + konfirmasi user.
2. UUID untuk semua primary key tabel custom.
3. Soft delete wajib di: `kendaraan`, `riwayat_servis`, `pengisian_bbm`, `data_pajak`.
4. Semua aksi terkait kendaraan wajib lewat gate/policy sesuai role per kendaraan
   (tabel `akses_kendaraan`), bukan role global Spatie.
5. Laravel 13: hindari `Gate::authorize()` untuk model instance dan `AuthorizesRequests`
   trait — gunakan `abort(403)` manual.
6. Kerjakan satu step per sesi sesuai `ROADMAP.md`; jangan loncat step tanpa diminta user.
7. Selalu update `PROGRESS.md` di akhir step dengan ringkasan yang jelas.
8. Jika requirement ambigu, tanya dulu sebelum menulis kode.
9. Setiap pembuatan kode atau function ditambahkan komentar agar lebih mudah saat maintenance

## Referensi
- `.agents/rules/database-schema.md` — skema database lengkap
- `.agents/rules/coding-standards.md` — konvensi kode & catatan teknis
- `ROADMAP.md` — 14 step pengembangan
- `PROGRESS.md` — status & histori step