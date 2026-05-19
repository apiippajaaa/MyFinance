<table>
    <thead>
        <tr>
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
                <td>{{ $t->amount }}</td>
            </tr>
        @endforeach
        <tr>
            <td colspan="4"><b>Total Pemasukan</b></td>
            <td><b>{{ $totalIncome }}</b></td>
        </tr>
    </tbody>
</table>
