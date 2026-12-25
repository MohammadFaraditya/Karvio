<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengisian BBM — {{ $kendaraan->nama_kendaraan }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 11pt;
            color: #1a202c;
            margin: 0;
            padding: 20px;
        }
        .header {
            border-bottom: 2px solid #0B3478;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .brand {
            font-size: 20pt;
            font-weight: bold;
            color: #0B3478;
            letter-spacing: -0.5px;
        }
        .subtitle {
            font-size: 12pt;
            color: #5A6B85;
            margin-top: 2px;
        }
        .meta-box {
            background-color: #F7F9FA;
            border: 1px solid #E2E8ED;
            border-radius: 6px;
            padding: 12px 16px;
            margin-bottom: 20px;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
        }
        .meta-table td {
            padding: 3px 0;
            font-size: 10pt;
        }
        .meta-label {
            color: #5A6B85;
            width: 120px;
        }
        .meta-value {
            font-weight: bold;
            color: #0B3478;
            font-family: monospace;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .data-table th {
            background-color: #0B3478;
            color: #ffffff;
            font-size: 9pt;
            text-transform: uppercase;
            padding: 8px 10px;
            text-align: left;
            border: 1px solid #0B3478;
        }
        .data-table td {
            padding: 8px 10px;
            border: 1px solid #E2E8ED;
            font-size: 9.5pt;
        }
        .data-table tr:nth-child(even) {
            background-color: #F7F9FA;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .mono {
            font-family: monospace;
        }
        .total-row td {
            font-weight: bold;
            background-color: #EEF1F4;
            border-top: 2px solid #0B3478;
            font-size: 10pt;
        }
        .footer {
            margin-top: 30px;
            font-size: 8pt;
            color: #5A6B85;
            text-align: right;
            border-top: 1px solid #E2E8ED;
            padding-top: 8px;
        }
    </style>
</head>
<body>

    {{-- HEADER BRAND --}}
    <div class="header">
        <div class="brand">KARVIO</div>
        <div class="subtitle">Laporan Transaksi Pengisian Bahan Bakar (BBM)</div>
    </div>

    {{-- INFORMATION BOX --}}
    <div class="meta-box">
        <table class="meta-table">
            <tr>
                <td class="meta-label">Nama Kendaraan:</td>
                <td class="meta-value">{{ $kendaraan->nama_kendaraan }}</td>
                <td class="meta-label">Plat Nomor:</td>
                <td class="meta-value">{{ $kendaraan->plat_nomor }}</td>
            </tr>
            <tr>
                <td class="meta-label">Merk / Model:</td>
                <td>{{ $kendaraan->merk }} {{ $kendaraan->model }} ({{ $kendaraan->tahun ?? '-' }})</td>
                <td class="meta-label">Odometer:</td>
                <td class="meta-value">{{ number_format($kendaraan->odometer_terakhir) }} km</td>
            </tr>
            <tr>
                <td class="meta-label">Periode Filter:</td>
                <td colspan="3">
                    @if ($startDate || $endDate)
                        <span class="mono">{{ $startDate ? date('d/m/Y', strtotime($startDate)) : 'Awal' }}</span> s/d 
                        <span class="mono">{{ $endDate ? date('d/m/Y', strtotime($endDate)) : 'Akhir' }}</span>
                    @else
                        Semua Catatan Riwayat
                    @endif
                </td>
            </tr>
        </table>
    </div>

    {{-- DATA TABLE --}}
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">No</th>
                <th style="width: 15%;">Tanggal</th>
                <th style="width: 20%;">Jenis BBM</th>
                <th style="width: 15%;" class="text-right">Liter</th>
                <th style="width: 15%;" class="text-right">Total Biaya (Rp)</th>
                <th style="width: 15%;" class="text-right">Odometer</th>
                <th style="width: 15%;" class="text-right">Efisiensi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bbmList as $index => $bbm)
                <tr>
                    <td class="text-center mono">{{ $index + 1 }}</td>
                    <td class="mono">{{ $bbm->tanggal->format('d/m/Y') }}</td>
                    <td><strong>{{ $bbm->hargaBbm->jenis_bbm ?? '-' }}</strong></td>
                    <td class="text-right mono">{{ number_format($bbm->liter, 2, ',', '.') }} L</td>
                    <td class="text-right mono">Rp {{ number_format($bbm->total_harga, 0, ',', '.') }}</td>
                    <td class="text-right mono">{{ number_format($bbm->odometer) }} km</td>
                    <td class="text-right mono">
                        {{ $bbm->km_per_liter ? number_format($bbm->km_per_liter, 2, ',', '.') . ' km/l' : '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 20px; color: #5A6B85;">
                        Tidak ada catatan pengisian BBM yang sesuai dengan filter.
                    </td>
                </tr>
            @endforelse
        </tbody>
        @if ($bbmList->isNotEmpty())
            <tfoot>
                <tr class="total-row">
                    <td colspan="3" class="text-right">TOTAL PENGELUARAN & LITER:</td>
                    <td class="text-right mono">{{ number_format($totalLiter, 2, ',', '.') }} L</td>
                    <td class="text-right mono">Rp {{ number_format($totalBiaya, 0, ',', '.') }}</td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
        @endif
    </table>

    {{-- FOOTER TIMESTAMP --}}
    <div class="footer">
        Dicetak otomatis dari Karvio System pada <span class="mono">{{ date('d/m/Y H:i') }} WIB</span>
    </div>

</body>
</html>
