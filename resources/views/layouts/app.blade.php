<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('judul', 'Data Pemain Olahraga')</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;600&family=Barlow+Condensed:wght@700&display=swap" rel="stylesheet">
<style>
body{font-family:Barlow,sans-serif;background:#f3f6f2;color:#10231a}
h1,h2,h5,.navbar-brand{font-family:'Barlow Condensed',sans-serif}
.lapangan{background:#0f5132;color:#fff;border-bottom:6px solid #c6f135}
.foto{width:100%;aspect-ratio:4/5;object-fit:cover}
</style>
</head>
<body>
<nav class="navbar navbar-dark lapangan">
  <div class="container">
    <a class="navbar-brand fs-3" href="{{ route('beranda') }}">Arena Pemain</a>
    <div class="d-flex gap-2">
      @auth
        <a class="btn btn-sm btn-outline-light" href="{{ route('pemain.index') }}">Kelola data</a>
        <form method="post" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-warning">Keluar</button></form>
      @else
        <a class="btn btn-sm btn-outline-light" href="{{ route('login') }}">Masuk</a>
      @endauth
    </div>
  </div>
</nav>
<main class="container py-4">
  @if (session('sukses'))<div class="alert alert-success">{{ session('sukses') }}</div>@endif
  @yield('isi')
</main>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
@stack('script')
</body>
</html>
