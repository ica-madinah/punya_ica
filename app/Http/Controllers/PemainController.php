<?php

namespace App\Http\Controllers;

use App\Models\Pemain;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class PemainController extends Controller
{
    public function beranda()
    {
        return view('beranda', ['pemain' => Pemain::latest()->get()]);
    }

    public function index()
    {
        return view('pemain.index', ['pemain' => Pemain::latest()->get()]);
    }

    public function create()
    {
        return view('pemain.form', ['pemain' => new Pemain()]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request, true);
        $data['gambar'] = $this->upload($request);
        Pemain::create($data);

        return redirect()->route('pemain.index')->with('sukses', 'Pemain berhasil ditambahkan.');
    }

    public function show(Pemain $pemain)
    {
        return view('pemain.show', compact('pemain'));
    }

    public function edit(Pemain $pemain)
    {
        return view('pemain.form', compact('pemain'));
    }

    public function update(Request $request, Pemain $pemain)
    {
        $data = $this->validasi($request, false);

        if ($request->hasFile('gambar')) {
            $lama = $pemain->gambar;
            $data['gambar'] = $this->upload($request);
            File::delete(public_path('uploads/'.$lama));
        }

        $pemain->update($data);

        return redirect()->route('pemain.index')->with('sukses', 'Data pemain berhasil diperbarui.');
    }

    public function destroy(Pemain $pemain)
    {
        File::delete(public_path('uploads/'.$pemain->gambar));
        $pemain->delete();

        return redirect()->route('pemain.index')->with('sukses', 'Pemain berhasil dihapus.');
    }

    public function pdf()
    {
        return Pdf::loadView('pemain.pdf', ['pemain' => Pemain::orderBy('id_pemain')->get()])
            ->setPaper('a4', 'landscape')
            ->download('laporan-pemain.pdf');
    }

    private function validasi(Request $request, bool $baru): array
    {
        return $request->validate([
            'gambar' => [$baru ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'nama_pemain' => 'required|string|max:100',
            'cabang_olahraga' => 'required|string|max:50',
            'klub' => 'required|string|max:100',
            'usia' => 'required|integer|min:5|max:80',
        ], [
            'required' => ':attribute wajib diisi.',
            'image' => ':attribute harus berupa gambar.',
            'mimes' => ':attribute harus berformat JPG atau PNG.',
            'uploaded' => ':attribute gagal diunggah (maksimal 2 MB).',
            'integer' => ':attribute harus berupa angka bulat.',
            'max.file' => ':attribute maksimal 2 MB.',
            'max.string' => ':attribute maksimal :max karakter.',
            'usia.min' => 'Usia minimal :min tahun.',
            'usia.max' => 'Usia maksimal :max tahun.',
        ]);
    }

    private function upload(Request $request): string
    {
        $file = $request->file('gambar');
        $nama = $file->hashName();
        $file->move(public_path('uploads'), $nama);

        return $nama;
    }
}