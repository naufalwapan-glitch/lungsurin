@extends('layout') @section('content')
<form method="post" enctype="multipart/form-data" action="{{ $item->exists ? route('items.update',$item) : route('items.store') }}" class="card card-body form-card mx-auto" style="max-width:860px">@csrf
    @if($item->exists) @method('PUT') @endif
    <h1 class="page-title">{{ $item->exists ? 'Ubah barang' : 'Tambah barang' }}</h1>
    <div class="row g-4">
        <div class="col-md-5">
            <label class="form-label" for="photo">Foto barang</label>
            <div class="dropzone {{ $item->exists ? 'has-image' : '' }}">
                <img class="dropzone-preview" alt="Pratinjau foto" @if($item->exists) src="{{ asset('storage/'.$item->photo) }}" @endif>
                <div class="dropzone-text"><strong>Tarik foto ke sini</strong><span>atau klik untuk memilih</span></div>
                <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" @required(!$item->exists)>
            </div>
            <div class="form-text dropzone-info">JPG, PNG, atau WebP, maksimal 2 MB.</div>
        </div>
        <div class="col-md-7">
            <label class="form-label" for="name">Nama barang</label>
            <input id="name" name="name" class="form-control mb-3" value="{{ old('name',$item->name) }}" required>
            <div class="row g-3 mb-3">
                <div class="col-sm-6"><label class="form-label" for="category_id">Kategori</label>
                    <select id="category_id" name="category_id" class="form-select">@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id',$item->category_id)==$c->id)>{{ $c->name }}</option>@endforeach</select></div>
                <div class="col-sm-6"><label class="form-label" for="condition">Kondisi</label>
                    <select id="condition" name="condition" class="form-select">@foreach(['Seperti baru','Baik','Perlu perbaikan'] as $k)<option @selected(old('condition',$item->condition)==$k)>{{ $k }}</option>@endforeach</select></div>
            </div>
            <label class="form-label" for="description">Deskripsi</label>
            <textarea id="description" name="description" rows="3" class="form-control mb-3" required>{{ old('description',$item->description) }}</textarea>
            <label class="form-label" for="location">Lokasi ambil</label>
            <input id="location" name="location" class="form-control mb-3" value="{{ old('location',$item->location) }}" required>
            <label class="form-label" for="whatsapp">Nomor WhatsApp</label>
            <input id="whatsapp" name="whatsapp" type="tel" inputmode="numeric" class="form-control mb-1" placeholder="08xxxxxxxxxx" value="{{ old('whatsapp', $item->exists ? $item->user->whatsapp : '') }}" autocomplete="off" required>
            <div class="form-text mb-3">Dipakai peminat untuk menghubungimu, berlaku untuk semua barangmu.</div>
            <button class="btn btn-success w-100">Simpan barang</button>
        </div>
    </div>
</form>
@endsection
