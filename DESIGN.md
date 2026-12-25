# Karvio — Design System

Dokumentasi visual language yang dipakai pada mockup dashboard Karvio (aplikasi pelacakan kendaraan: servis, pajak, ban, dan pengeluaran).

## 1. Brand

- **Nama produk:** Karvio
- **Logo mark:** ikon "K" berbentuk jalan bercabang dengan aksen gauge kecepatan hijau, melambangkan mobilitas + tracking.
- **Wordmark:** "Karvio" — Space Grotesk 600, warna biru utama.

## 2. Palet warna

| Token | Hex | Penggunaan |
|---|---|---|
| Primary (Navy) | `#0B3478` | Judul, angka penting, ikon aktif, teks di atas badge putih |
| Background app | `#F7F9FA` | Latar utama layar |
| Surface card | `#FFFFFF` | Kartu kendaraan, kartu metrik, list transaksi |
| Border | `#E2E8ED` | Garis tepi kartu (1px) |
| Icon bg netral | `#EEF1F4` | Lingkaran ikon di baris transaksi |
| Text secondary | `#5A6B85` | Label kecil, subteks |
| Success (hijau) | `#1B8A4E` | Status "Aman" (servis oli) |
| Warning (amber) | `#E08A1E` | Status "Mendekati" (pajak) |
| Danger (merah) | `#DC4B33` | Status "Lewat" (ganti ban) |

Setiap warna status punya versi tint 12% opacity untuk latar badge (`rgba(r,g,b,0.12)`), dengan teks memakai warna solidnya.

## 3. Tipografi

| Font | Weight | Penggunaan |
|---|---|---|
| Space Grotesk | 600 | Nama produk, nama kendaraan (heading) |
| Space Grotesk | 500 | — |
| Inter | 400/500 | Body text, label, subteks |
| JetBrains Mono | 500/600 | Semua angka: odometer, nominal rupiah, plat nomor, persentase gauge, tanggal |

Aturan: **semua nilai numerik dan kode (plat nomor, tanggal, rupiah) memakai monospace** agar terasa presisi seperti data kendaraan/telemetri; teks naratif/label memakai Inter.

Skala ukuran:
- Heading kartu kendaraan: 18px / 600
- Nama produk (navbar): 17px / 600
- Odometer besar: 22px
- Angka metrik (biaya): 18px
- Label kecil / subteks: 11px
- Body list: 13px
- Badge status: 10px

## 4. Layout & spacing

- Container browser-frame: padding 10px, radius 12px, dengan 3 dot "traffic light" + address bar palsu (`karvio.app/dashboard`) untuk kesan mockup browser.
- Kanvas app: padding 20px, radius 10px, background `#F7F9FA`.
- Antar-kartu: gap 12–14px.
- Kartu: radius 12–16px, border 1px `#E2E8ED`, padding 14–18px.
- Kartu utama kendaraan pakai shadow halus: `0 1px 3px rgba(11,52,120,0.08)`.

## 5. Komponen

### Navbar
Logo mark + wordmark di kiri; ikon lonceng + avatar inisial (lingkaran abu, teks navy) di kanan.

### Kartu kendaraan
- Kiri: nama model + badge plat nomor (border navy 1.5px, radius 6px, teks mono berspasi lebar).
- Kanan: odometer besar + label kecil di bawahnya, rata kanan.

### Gauge ring (status servis / pajak / ban)
- SVG lingkaran 72×72, radius 30, stroke 6.
- Track abu `#E2E8ED` di belakang, arc warna status di depan (`stroke-dasharray` proporsional terhadap keliling ±188.5).
- Teks nilai di tengah (mono, 13–14px).
- Label di bawah (Inter 500, 12px, navy).
- Badge status kecil (pill, 10px, tint 12% dari warna status).

Tiga status: **Servis oli** (hijau/Aman), **Pajak tahunan** (amber/Mendekati), **Ganti ban** (merah/Lewat) — pola warna mengikuti urgensi, bukan urutan tetap.

### Kartu metrik ringkasan
Grid 2 kolom, tiap kartu: label 11px abu di atas, nilai rupiah 18px mono navy di bawah.

### List transaksi
Baris dengan: ikon bulat (bg `#EEF1F4`) — judul + subjudul (Inter) — tanggal rata kanan (mono). Antar baris dipisah border tipis, baris terakhir tanpa border.

## 6. Ikonografi

Tabler Icons (outline), 15–16px, warna `#5A6B85`. Contoh yang dipakai: `ti-bell`, `ti-gas-station`, `ti-tool`.

## 7. Prinsip desain

1. **Data-first** — semua angka dibuat mono agar mudah dipindai dan terasa akurat.
2. **Status by color** — hijau/amber/merah konsisten dipakai untuk aman/mendekati/lewat di seluruh app, bukan hanya di gauge.
3. **Flat & clean** — tanpa gradient, shadow minimal hanya di kartu utama untuk hierarki.
4. **Rounded generous** — radius 10–16px pada kartu besar, 6px pada elemen kecil (badge plat), pill penuh pada badge status.