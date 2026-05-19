<table>
    <thead>
        <tr style="background-color:#fdecea; color:#b71c1c;">
            <th>Tanggal</th>
            <th>Kategori</th>
            <th>Akun</th>
            <th>Deskripsi</th>
            <th>Jumlah</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($transactions as $t)
            <tr>
                <td>{{ $t->date }}</td>
                <td>{{ $t->category->name ?? $t->custom_category_name }}</td>
                <td>{{ $t->account->name }}</td>
                <td>{{ $t->description ?? '-' }}</td>
                <td>-Rp {{ number_format($t->amount, 0, ',', '.') }}</td>
            </tr>
        @endforeach
        <tr style="font-weight:bold; background:#ffebee;">
            <td colspan="4">Total Pengeluaran</td>
            <td>-Rp {{ number_format($totalExpense, 0, ',', '.') }}</td>
        </tr>
    </tbody>
</table>
