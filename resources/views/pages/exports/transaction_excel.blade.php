<table>
    <thead>
        <tr style="background-color:#1565c0; color:white; text-align:left;">
            <th style="padding:8px;">Tanggal</th>
            <th style="padding:8px;">Tipe</th>
            <th style="padding:8px;">Kategori</th>
            <th style="padding:8px;">Akun</th>
            <th style="padding:8px;">Deskripsi</th>
            <th style="padding:8px; text-align:right;">Jumlah</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($transactions as $t)
            <tr>
                <td style="padding:6px;">{{ date('d M Y', strtotime($t->date)) }}</td>
                <td style="padding:6px;">
                    @if ($t->type === 'income')
                        Pemasukan
                    @elseif ($t->type === 'expense')
                        Pengeluaran
                    @else
                        Transfer
                    @endif
                </td>
                <td style="padding:6px;">{{ $t->category->name ?? $t->custom_category_name }}</td>
                <td style="padding:6px;">{{ $t->account->name }}</td>
                <td style="padding:6px;">{{ $t->description ?? '-' }}</td>
                <td style="padding:6px; text-align:right;">
                    @if ($t->type === 'income')
                        +{{ number_format($t->amount, 0, ',', '.') }}
                    @elseif ($t->type === 'expense')
                        -{{ number_format($t->amount, 0, ',', '.') }}
                    @else
                        {{ number_format($t->amount, 0, ',', '.') }}
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" style="text-align:center; padding:8px;">Tidak ada transaksi.</td>
            </tr>
        @endforelse

        {{-- Total Section --}}
        <tr style="font-weight:bold; background-color:#e3f2fd;">
            <td colspan="5">Total Pemasukan</td>
            <td style="text-align:right;">
                {{ number_format($transactions->where('type', 'income')->sum('amount'), 0, ',', '.') }}</td>
        </tr>
        <tr style="font-weight:bold; background-color:#e3f2fd;">
            <td colspan="5">Total Pengeluaran</td>
            <td style="text-align:right;">
                {{ number_format($transactions->where('type', 'expense')->sum('amount'), 0, ',', '.') }}</td>
        </tr>
        <tr style="font-weight:bold; background-color:#bbdefb;">
            <td colspan="5">Saldo Akhir</td>
            <td style="text-align:right;">
                {{ number_format(
                    $transactions->where('type', 'income')->sum('amount') - $transactions->where('type', 'expense')->sum('amount'),
                    0,
                    ',',
                    '.',
                ) }}
            </td>
        </tr>
    </tbody>
</table>
