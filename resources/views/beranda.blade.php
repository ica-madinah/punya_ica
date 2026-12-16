@extends('layouts.app')
@section('isi')
<h1 class="display-5">Daftar pemain olahraga</h1>
<input id="cari" class="form-control my-3" placeholder="Cari nama, cabang, atau klub">
<div class="row g-3">
@forelse ($pemain as $p)
  <div class="col-6 col-md-4 col-lg-3 kartu">
    <div class="card h-100">
      <img class="foto card-img-top" src="{{ asset('uploads/'.$p->gambar) }}" alt="{{ $p->nama_pemain }}">
      <div class="card-body">
        <h5 class="fs-4 mb-1">{{ $p->nama_pemain }}</h5>
        <div>{{ $p->cabang_olahraga }}</div>
        <div class="text-muted">{{ $p->klub }}</div>
        <span class="badge text-bg-success mt-2">{{ $p->usia }} tahun</span>
      </div>
    </div>
  </div>
@empty
  <p>Belum ada data pemain.</p>
@endforelse
</div>
@endsection
@push('script')
<script>
$('#cari').on('input', function () {
  const kata = this.value.toLowerCase();
  $('.kartu').each(function () { $(this).toggle($(this).text().toLowerCase().includes(kata)); });
});
</script>
@endpush
