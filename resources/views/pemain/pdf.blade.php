<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<style>
body{font-family:DejaVu Sans,sans-serif;font-size:11px}
h2{text-align:center}
table{width:100%;border-collapse:collapse}
th,td{border:1px solid #333;padding:5px}
th{background:#d9ead3}
</style>
</head>
<body>
<h2>Laporan Data Pemain Olahraga</h2>
<p>Dicetak: {{ now('Asia/Jakarta')->format('d-m-Y H:i') }} WIB</p>
<table>
<tr><th>ID</th><th>Gambar</th><th>Nama Pemain</th><th>Cabang Olahraga</th><th>Klub</th><th>Usia</th></tr>
@foreach ($pemain as $p)
<tr>
  <td>{{ $p->id_pemain }}</td>
  <td>@if (is_file(public_path('uploads/'.$p->gambar)))<img src="{{ public_path('uploads/'.$p->gambar) }}" width="50">@endif</td>
  <td>{{ $p->nama_pemain }}</td><td>{{ $p->cabang_olahraga }}</td><td>{{ $p->klub }}</td><td>{{ $p->usia }}</td>
</tr>
@endforeach
</table>
</body>
</html>