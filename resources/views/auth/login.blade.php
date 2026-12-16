@extends('layouts.app')
@section('judul', 'Masuk')
@section('isi')
<div class="card mx-auto shadow-sm" style="max-width:380px">
  <div class="card-body p-4">
    <h1 class="h2 text-center">Masuk admin</h1>
    @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <form method="post" action="{{ route('login') }}">
      @csrf
      <label class="form-label" for="username">Username</label>
      <input class="form-control mb-3" id="username" name="username" value="{{ old('username') }}" required autofocus>
      <label class="form-label" for="password">Password</label>
      <input class="form-control mb-3" id="password" type="password" name="password" required>
      <button class="btn btn-success w-100">Masuk</button>
    </form>
  </div>
</div>
@endsection