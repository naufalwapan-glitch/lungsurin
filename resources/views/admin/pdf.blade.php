<h3>
    Rekap Barang LungsurIn</h3>
<table border="1" cellpadding="6" width="100%">
    <tr>
        <th>Nama</th>
        <th>Kategori</th>
        <th>Status</th>
    </tr>
    @foreach ($items as $i)
        <tr>
            <td>{{ $i->name }}</td>
            <td>{{ $i->category->name }}</td>
            <td>{{ $i->status }}</td>
        </tr>
    @endforeach
</table>
