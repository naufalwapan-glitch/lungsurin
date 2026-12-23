@extends('layout') @section('content')
    <form method="post" class="card card-body mx-auto" style="max-width:420px">@csrf<h4>Daftar</h4>
        @foreach (['name' => ['text', 'Nama'], 'email' => ['email', 'Email'], 'whatsapp' => ['text', 'Nomor WA (08…)'], 'password' => ['password', 'Password (min. 8)'], 'password_confirmation' => ['password', 'Ulangi password']] as $n => [$type, $label])
            <input name="{{ $n }}" type="{{ $type }}" class="form-control mb-2"
                placeholder="{{ $label }}" value="{{ $type === 'password' ? '' : old($n) }}" required>
        @endforeach
        <button class="btn btn-success">Daftar</button>
    </form>
@endsection
