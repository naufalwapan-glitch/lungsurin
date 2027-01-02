@extends('layout') @section('content')
    <form method="post" class="card card-body form-card mx-auto" style="max-width:440px">@csrf
        <h1 class="page-title">Daftar</h1>
        @foreach (['name' => ['text', 'Nama'], 'email' => ['email', 'Email'], 'password' => ['password', 'Password (min. 8)'], 'password_confirmation' => ['password', 'Ulangi password']] as $n => [$type, $label])
            <label class="form-label" for="{{ $n }}">{{ $label }}</label>
            <input id="{{ $n }}" name="{{ $n }}" type="{{ $type }}" class="form-control mb-3"
                value="{{ $type === 'password' ? '' : old($n) }}" required>
        @endforeach
        <button class="btn btn-success">Daftar</button>
    </form>
@endsection
