@extends('layouts.app')
@section('judul', $pemain->nama_pemain)
@section('isi')
<div class="card mx-auto" style="max-width:360px">
  <img class="foto card-img-top" src="{{ asset('uploads/'.$pemain->gambar) }}" alt="{{ $pemain->nama_pemain }}">
  <div class="card-body">
    <h1 class="h2">{{ $pemain->nama_pemain }}</h1>
    <p>ID Pemain: {{ $pemain->id_pemain }}<br>Cabang: {{ $pemain->cabang_olahraga }}<br>Klub: {{ $pemain->klub }}<br>Usia: {{ $pemain->usia }} tahun</p>
    <a class="btn btn-secondary" href="{{ route('pemain.index') }}">Kembali</a>
  </div>
</div>
@endsection
