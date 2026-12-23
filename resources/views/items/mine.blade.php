@extends('layout') @section('content')
<h4>Barangku</h4>
@forelse($items as $i)<div class="card card-body mb-2 d-flex flex-row flex-wrap gap-2 align-items-center">
<a class="me-auto" href="{{ route('items.show',$i) }}">{{ $i->name }} ({{ $i->status }})</a>
@include('items.partials.actions')
</div>
@empty<p>Belum ada barang.</p>@endforelse
@endsection
