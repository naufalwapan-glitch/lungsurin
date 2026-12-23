@extends('layout') @section('content')
    <a class="btn btn-success" href="{{ route('admin.excel') }}">Excel</a> <a class="btn btn-danger"
        href="{{ route('admin.pdf') }}">PDF</a>
    <p class="mt-3">Tersedia: {{ $items->where('status', 'tersedia')->count() }} · Diadopsi:
        {{ $items->where('status', 'diadopsi')->count() }}</p>
    <canvas id="chart" height="90" data-labels='@json($categories->pluck('name'))'
        data-values='@json($categories->pluck('items_count'))'></canvas>
    <h5 class="mt-4">Kategori</h5>
    <form method="post" action="{{ route('admin.categories.store') }}" class="d-flex gap-2 mb-2">@csrf<input name="name"
            class="form-control" placeholder="Kategori baru" required><button class="btn btn-success">Tambah</button></form>
    @foreach ($categories as $c)
        <div class="d-flex gap-2 mb-1">
            <form method="post" action="{{ route('admin.categories.update', $c) }}" class="d-flex gap-2">@csrf
                @method('PUT')<input name="name" class="form-control" value="{{ $c->name }}"><button
                    class="btn btn-warning">Ubah</button></form>
            <form method="post" action="{{ route('admin.categories.destroy', $c) }}" data-confirm="Hapus kategori?">@csrf
                @method('DELETE')<button class="btn btn-danger">Hapus</button></form>
        </div>
    @endforeach
    <h5 class="mt-4">Barang</h5>
    <table class="table datatable">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Pemilik</th>
                <th>Kategori</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $i)
                <tr>
                    <td>{{ $i->name }}</td>
                    <td>{{ $i->user->name }}</td>
                    <td>{{ $i->category->name }}</td>
                    <td>{{ $i->status }}</td>
                    <td>
                        <form method="post" action="{{ route('items.destroy', $i) }}" data-confirm="Hapus barang ini?">
                            @csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
