@extends('layout') @section('content')
<form method="post" enctype="multipart/form-data" action="{{ $item->exists ? route('items.update',$item) : route('items.store') }}" class="card card-body">@csrf
@if($item->exists) @method('PUT') @endif
<input name="name" class="form-control mb-2" placeholder="Nama barang" value="{{ old('name',$item->name) }}" required>
<select name="category_id" class="form-select mb-2">@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id',$item->category_id)==$c->id)>{{ $c->name }}</option>@endforeach</select>
<select name="condition" class="form-select mb-2">@foreach(['Seperti baru','Baik','Perlu perbaikan'] as $k)<option @selected(old('condition',$item->condition)==$k)>{{ $k }}</option>@endforeach</select>
<textarea name="description" class="form-control mb-2" placeholder="Deskripsi" required>{{ old('description',$item->description) }}</textarea>
<input name="location" class="form-control mb-2" placeholder="Lokasi ambil" value="{{ old('location',$item->location) }}" required>
<input name="photo" type="file" accept="image/*" class="form-control mb-2">
<button class="btn btn-success">Simpan</button></form>
@endsection
