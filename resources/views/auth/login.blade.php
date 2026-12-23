@extends('layout') @section('content')
<form method="post" class="card card-body mx-auto" style="max-width:420px">@csrf<h4>Masuk</h4>
<input name="email" type="email" class="form-control mb-2" placeholder="Email" value="{{ old('email') }}" required>
<input name="password" type="password" class="form-control mb-2" placeholder="Password" required>
<button class="btn btn-success">Masuk</button></form>
@endsection
