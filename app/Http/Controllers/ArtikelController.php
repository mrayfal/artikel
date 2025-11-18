<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Artikel;

class ArtikelController extends Controller
{
    /**
     * Menampilkan daftar artikel
     */
    public function index()
    {
        $artikel = Artikel::latest()->paginate(10);
        return view('artikel.index', compact('artikel'));
    }

    /**
     * Form membuat artikel
     */
    public function create()
    {
        return view('artikel.buat');
    }

    /**
     * Simpan artikel
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'gambar_1' => 'nullable|image|mimes:jpg,jpeg,png',
            'tanggal' => 'required|date',
            'penulis' => 'required|string|max:255',
            'deskripsi_1' => 'nullable|string',
            'materi_pdf' => 'nullable|mimes:pdf',
            'gambar_2' => 'nullable|image|mimes:jpg,jpeg,png',
            'deskripsi_2' => 'nullable|string',
        ]);

        // siapkan data awal
        $data = $request->only([
            'judul',
            'tanggal',
            'penulis',
            'deskripsi_1',
            'deskripsi_2'
        ]);

        // upload Gambar 1
        if ($request->hasFile('gambar_1')) {
            $data['gambar_1'] = $request->file('gambar_1')->store('gambar_artikel', 'public');
        }

        // upload PDF
        if ($request->hasFile('materi_pdf')) {
            $data['materi_pdf'] = $request->file('materi_pdf')->store('materi_pdf', 'public');
        }

        // upload Gambar 2
        if ($request->hasFile('gambar_2')) {
            $data['gambar_2'] = $request->file('gambar_2')->store('gambar_artikel', 'public');
        }

        // simpan data
        Artikel::create($data);

        return redirect()->route('artikel.index')
            ->with('success', 'Artikel berhasil dibuat!');
    }

    /**
     * Tampilkan artikel lengkap
     */
    public function show($id)
    {
        $artikel = Artikel::findOrFail($id);
        return view('artikel.show', compact('artikel'));
    }

    /**
     * Form edit artikel
     */
    public function edit($id)
    {
        $artikel = Artikel::findOrFail($id);
        return view('artikel.edit', compact('artikel'));
    }

    /**
     * Update artikel
     */
    public function update(Request $request, $id)
    {
        $artikel = Artikel::findOrFail($id);

        $request->validate([
            'judul' => 'required|string|max:255',
            'gambar_1' => 'nullable|image|mimes:jpg,jpeg,png',
            'tanggal' => 'required|date',
            'penulis' => 'required|string|max:255',
            'deskripsi_1' => 'nullable|string',
            'materi_pdf' => 'nullable|mimes:pdf',
            'gambar_2' => 'nullable|image|mimes:jpg,jpeg,png',
            'deskripsi_2' => 'nullable|string',
        ]);

        $data = $request->only([
            'judul',
            'tanggal',
            'penulis',
            'deskripsi_1',
            'deskripsi_2'
        ]);

        // update file bila ada
        if ($request->hasFile('gambar_1')) {
            $data['gambar_1'] = $request->file('gambar_1')->store('gambar_artikel', 'public');
        }

        if ($request->hasFile('materi_pdf')) {
            $data['materi_pdf'] = $request->file('materi_pdf')->store('materi_pdf', 'public');
        }

        if ($request->hasFile('gambar_2')) {
            $data['gambar_2'] = $request->file('gambar_2')->store('gambar_artikel', 'public');
        }

        $artikel->update($data);

        return redirect()->route('artikel.index')
            ->with('success', 'Artikel berhasil diperbarui!');
    }

    /**
     * Hapus artikel
     */
    public function destroy($id)
    {
        $artikel = Artikel::findOrFail($id);
        $artikel->delete();

        return redirect()->route('artikel.index')
            ->with('success', 'Artikel berhasil dihapus!');
    }
}
