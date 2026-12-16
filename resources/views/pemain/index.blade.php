@extends('layouts.app')
@section('judul', 'Kelola Pemain')
@section('isi')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
  <h1 class="h2">Data pemain</h1>
  <div>
    <a class="btn btn-success" href="{{ route('pemain.create') }}">Tambah pemain</a>
    <a class="btn btn-danger" href="{{ route('pemain.pdf') }}">Export PDF</a>
  </div>
</div>
<div class="table-responsive bg-white p-3 rounded">
<table id="tabel" class="table table-striped align-middle">
  <thead><tr><th>ID Pemain</th><th>Gambar</th><th>Nama Pemain</th><th>Cabang Olahraga</th><th>Klub</th><th>Usia</th><th>Aksi</th></tr></thead>
  <tbody>
  @foreach ($pemain as $p)
    <tr>
      <td>{{ $p->id_pemain }}</td>
      <td><img src="{{ asset('uploads/'.$p->gambar) }}" width="60" alt=""></td>
      <td>{{ $p->nama_pemain }}</td>
      <td>{{ $p->cabang_olahraga }}</td>
      <td>{{ $p->klub }}</td>
      <td>{{ $p->usia }}</td>
      <td class="text-nowrap">
        <a class="btn btn-sm btn-info" href="{{ route('pemain.show', $p) }}">Lihat</a>
        <a class="btn btn-sm btn-warning" href="{{ route('pemain.edit', $p) }}">Edit</a>
        <form class="d-inline" method="post" action="{{ route('pemain.destroy', $p) }}" onsubmit="return confirm('Hapus pemain ini?')">
          @csrf @method('DELETE')
          <button class="btn btn-sm btn-danger">Hapus</button>
        </form>
      </td>
    </tr>
  @endforeach
  </tbody>
</table>
</div>
@endsection
@push('script')
<script>$('#tabel').DataTable({ order: [[0, 'desc']], columnDefs: [{ orderable: false, targets: [1, 6] }] });</script>
@endpush