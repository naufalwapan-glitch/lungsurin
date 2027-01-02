@extends('layout') @section('content')
<form method="post" class="card card-body form-card mx-auto" style="max-width:440px">@csrf
    <h1 class="page-title">Masuk</h1>
    <label class="form-label" for="email">Email</label>
    <input id="email" name="email" type="email" class="form-control mb-3" value="{{ old('email') }}" required>
    <label class="form-label" for="password">Password</label>
    <input id="password" name="password" type="password" class="form-control mb-3" required>
    <button class="btn btn-success">Masuk</button>
</form>
@endsection
