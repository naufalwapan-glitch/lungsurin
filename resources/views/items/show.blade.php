@extends('layout') @section('content')
<div class="row g-4"><div class="col-md-5"><img src="{{ asset('storage/'.$item->photo) }}" class="img-fluid rounded" alt="{{ $item->name }}"></div>
<div class="col-md-7"><h3>{{ $item->name }}</h3><p>{{ $item->category->name }} · {{ $item->condition }} · {{ $item->status }}</p><p>{{ $item->description }}</p><p>Lokasi: {{ $item->location }}</p>
@if($item->status==='tersedia' && $item->user->whatsapp)
@auth<a class="btn btn-success" target="_blank" rel="noopener" href="https://wa.me/{{ preg_replace('/^0/','62',$item->user->whatsapp) }}?text={{ urlencode('Halo, saya tertarik dengan '.$item->name) }}">Hubungi via WhatsApp</a>
@else<a class="btn btn-success" href="{{ route('login') }}">Masuk untuk menghubungi</a>@endauth
@endif
<a class="btn btn-outline-secondary" href="{{ route('items.download',$item) }}">Unduh foto</a></div></div>
@endsection
