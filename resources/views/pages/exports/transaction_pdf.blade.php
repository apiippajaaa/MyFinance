<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Laporan Semua Transaksi</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 25px;
        }

        /* === HEADER === */
        .report-header {
            border-bottom: 3px solid #1565c0;
            padding-bottom: 10px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .report-title {
            font-size: 22px;
            font-weight: bold;
            color: #0d47a1;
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

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            border-radius: 8px;
            overflow: hidden;
        }

        thead tr {
            background: #1565c0;
            color: #fff;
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
            background: #f0f4ff;
        }

        tbody tr:nth-child(odd) {
            background: #fff;
        }

        tbody tr:hover {
            background: #e3f2fd;
        }

        td {
            vertical-align: top;
        }

        .text-right {
            text-align: right;
        }

        .total {
            font-weight: bold;
            background: #bbdefb;
            border-top: 2px solid #1565c0;
            color: #0d47a1;
        }

        .footer {
            text-align: right;
            font-size: 10.5px;
            color: #555;
            margin-top: 30px;
            border-top: 1px solid #ccc;
            padding-top: 6px;
            font-style: italic;
        }

        .badge {
            background: #e3f2fd;
            color: #1565c0;
            border: 1px solid #90caf9;
            border-radius: 4px;
            padding: 2px 6px;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .type-income {
            color: #2e7d32;
            font-weight: 600;
        }

        .type-expense {
            color: #c62828;
            font-weight: 600;
        }

        .type-transfer {
            color: #1565c0;
            font-weight: 600;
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
            <h1 class="report-title">Laporan Semua Transaksi</h1>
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
                <th style="width: 12%;">Tanggal</th>
                <th style="width: 12%;">Tipe</th>
                <th style="width: 18%;">Kategori</th>
                <th style="width: 18%;">Akun</th>
                <th style="width: 30%;">Deskripsi</th>
                <th style="width: 10%;" class="text-right">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $t)
                <tr>
                    <td>{{ date('d M Y', strtotime($t->date)) }}</td>
                    <td>
                        @if ($t->type === 'income')
                            <span class="type-income">Pemasukan</span>
                        @elseif ($t->type === 'expense')
                            <span class="type-expense">Pengeluaran</span>
                        @else
                            <span class="type-transfer">Transfer</span>
                        @endif
                    </td>
                    <td>{{ $t->category->name ?? $t->custom_category_name }}</td>
                    <td>{{ $t->account->name }}</td>
                    <td>{{ $t->description ?? '-' }}</td>
                    <td class="text-right">
                        @if ($t->type === 'income')
                            +Rp {{ number_format($t->amount, 0, ',', '.') }}
                        @elseif ($t->type === 'expense')
                            -Rp {{ number_format($t->amount, 0, ',', '.') }}
                        @else
                            Rp {{ number_format($t->amount, 0, ',', '.') }}
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center; padding:15px; color:#777;">
                        Tidak ada transaksi untuk periode ini.
                    </td>
                </tr>
            @endforelse

            {{-- Total Section --}}
            <tr class="total">
                <td colspan="5">Total Pemasukan</td>
                <td class="text-right">Rp {{ number_format($totalIncome, 0, ',', '.') }}</td>
            </tr>
            <tr class="total">
                <td colspan="5">Total Pengeluaran</td>
                <td class="text-right">Rp {{ number_format($totalExpense, 0, ',', '.') }}</td>
            </tr>
            <tr class="total">
                <td colspan="5">Saldo Akhir</td>
                <td class="text-right">Rp {{ number_format($balance, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    {{-- FOOTER --}}
    <div class="footer">
        <p>Laporan ini dihasilkan otomatis oleh sistem keuangan — {{ config('app.name', 'Aplikasi Keuangan') }}</p>
    </div>
</body>

</html>
