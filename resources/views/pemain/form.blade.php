@extends('layouts.app')
@section('judul', $pemain->exists ? 'Edit Pemain' : 'Tambah Pemain')
@section('isi')
<div class="card mx-auto" style="max-width:600px"><div class="card-body">
<h1 class="h2">{{ $pemain->exists ? 'Edit pemain' : 'Tambah pemain' }}</h1>
@if ($errors->any())
  <div class="alert alert-danger">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
@endif
<form method="post" enctype="multipart/form-data" novalidate
      action="{{ $pemain->exists ? route('pemain.update', $pemain) : route('pemain.store') }}">
  @csrf
  @if ($pemain->exists) @method('PUT') @endif
  @foreach (['nama_pemain' => 'Nama Pemain', 'cabang_olahraga' => 'Cabang Olahraga', 'klub' => 'Klub', 'usia' => 'Usia'] as $k => $label)
    <label class="form-label" for="{{ $k }}">{{ $label }}</label>
    <input class="form-control mb-3 @error($k) is-invalid @enderror" id="{{ $k }}" name="{{ $k }}"
           type="{{ $k === 'usia' ? 'number' : 'text' }}" value="{{ old($k, $pemain->$k) }}">
  @endforeach
  <label class="form-label" for="gambar">Gambar (JPG/PNG, maks. 2 MB)</label>
  <input class="form-control mb-3 @error('gambar') is-invalid @enderror" id="gambar" type="file" name="gambar" accept=".jpg,.jpeg,.png">
  @if ($pemain->exists)<img class="mb-3 d-block" width="100" src="{{ asset('uploads/'.$pemain->gambar) }}" alt="Foto saat ini">@endif
  <button class="btn btn-success">Simpan</button>
  <a class="btn btn-secondary" href="{{ route('pemain.index') }}">Batal</a>
</form>
</div></div>
@endsection
