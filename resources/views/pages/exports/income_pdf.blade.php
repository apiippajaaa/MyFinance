<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Laporan Pemasukan</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
            background-color: #fff;
            margin: 25px;
        }

        /* === HEADER === */
        .report-header {
            border-bottom: 3px solid #2e7d32;
            padding-bottom: 10px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .report-title {
            font-size: 22px;
            font-weight: bold;
            color: #1b5e20;
            margin: 0;
        }

        .report-info {
            text-align: right;
            font-size: 11px;
            color: #555;
        }

        .report-info span {
            display: block;
        }

        /* === TABLE === */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            border-radius: 8px;
            overflow: hidden;
        }

        thead tr {
            background: #2e7d32;
            /* hijau gelap */
            color: #ffffff;
            /* putih */
        }

        th,
        td {
            padding: 9px 10px;
            border: 1px solid #ccc;
        }

        th {
            text-align: left;
            font-weight: 700;
            font-size: 13px;
            letter-spacing: 0.3px;
            text-transform: uppercase;
        }

        tbody tr:nth-child(even) {
            background: #f1f8e9;
        }

        tbody tr:nth-child(odd) {
            background: #ffffff;
        }

        tbody tr:hover {
            background: #e8f5e9;
        }

        td {
            vertical-align: top;
        }

        .text-right {
            text-align: right;
        }

        /* === TOTAL BAR === */
        .total {
            background: #a5d6a7;
            font-weight: bold;
            border-top: 2px solid #2e7d32;
            color: #1b5e20;
        }

        /* === FOOTER === */
        .footer {
            text-align: right;
            font-size: 10.5px;
            color: #555;
            margin-top: 30px;
            border-top: 1px solid #ccc;
            padding-top: 6px;
            font-style: italic;
        }

        /* === BADGE === */
        .badge {
            background: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #a5d6a7;
            border-radius: 4px;
            padding: 2px 6px;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        @page {
            margin: 25px;
        }
    </style>
</head>

<body>
    {{-- HEADER --}}
    <div class="report-header">
        <div>
            <h1 class="report-title">Laporan Pemasukan</h1>
            <span class="badge">Keuangan</span>
        </div>
        <div class="report-info">
            <span><strong>Tanggal Cetak:</strong> {{ date('d M Y, H:i') }}</span>
            @if ($startDate || $endDate)
                <span><strong>Periode:</strong>
                    {{ $startDate ? date('d M Y', strtotime($startDate)) : 'Awal' }} -
                    {{ $endDate ? date('d M Y', strtotime($endDate)) : 'Sekarang' }}
                </span>
            @endif
        </div>
    </div>

    {{-- TABEL --}}
    <table>
        <thead>
            <tr>
                <th style="width: 15%;">Tanggal</th>
                <th style="width: 18%;">Kategori</th>
                <th style="width: 18%;">Akun</th>
                <th style="width: 34%;">Deskripsi</th>
                <th style="width: 15%;" class="text-right">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $t)
                <tr>
                    <td>{{ date('d M Y', strtotime($t->date)) }}</td>
                    <td>{{ $t->category->name ?? $t->custom_category_name }}</td>
                    <td>{{ $t->account->name }}</td>
                    <td>{{ $t->description ?? '-' }}</td>
                    <td class="text-right">Rp {{ number_format($t->amount, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center; padding:15px; color:#777;">
                        Tidak ada data pemasukan untuk periode ini.
                    </td>
                </tr>
            @endforelse
            <tr class="total">
                <td colspan="4">Total Pemasukan</td>
                <td class="text-right">Rp {{ number_format($totalIncome, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    {{-- FOOTER --}}
    <div class="footer">
        <p>Laporan ini dihasilkan otomatis oleh sistem keuangan Anda — {{ config('app.name', 'Aplikasi Keuangan') }}</p>
    </div>
</body>

</html>
