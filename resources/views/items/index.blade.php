@extends('layout') @section('content')
<form class="row g-2 mb-3"><div class="col-md-6"><input name="q" class="form-control" placeholder="Cari barang" value="{{ request('q') }}"></div>
<div class="col-md-4"><select name="category" class="form-select"><option value="">Semua kategori</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category')==$c->id)>{{ $c->name }}</option>@endforeach</select></div>
<div class="col-md-2"><button class="btn btn-success w-100">Cari</button></div></form>
<div class="row g-3">@forelse($items as $i)
@include('items.partials.card')
@empty<p>Belum ada barang.</p>@endforelse</div>
<div class="mt-3">{{ $items->links() }}</div>
@endsection
