<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class DataBukuController extends Controller
{
    public function index()
    {
        $buku = Buku::latest()->get();
        return view('admin.buku.index', compact('buku'));
    }

    public function create()
    {
        $kategori = Kategori::all();

    return view('admin.buku.create', compact('kategori'));
    }

   public function store(Request $request)
{
    $request->validate([
        'kategori_id' => 'required|exists:kategoris,id',
        'judul_buku' => 'required',
        'pengarang' => 'required',
        'penerbit' => 'required',
        'tahun_terbit' => 'required|digits:4',
        'kondisi' => 'required|in:baik,rusak',
        'stok' => 'required|integer',
        'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $data = $request->only([
        'kategori_id',
        'judul_buku',
        'pengarang',
        'penerbit',
        'tahun_terbit',
        'kondisi',
        'stok',
    ]);

    // upload gambar
    if ($request->hasFile('gambar')) {
        $data['gambar'] = $request->file('gambar')->store('buku', 'public');
    }

    Buku::create($data);

    return redirect()->route('admin.buku.index')
        ->with('success', 'Buku berhasil ditambahkan');
}
    public function edit($id)
    {
         $buku = Buku::findOrFail($id);
        $kategori = Kategori::all();

    return view('admin.buku.edit', compact('buku', 'kategori'));
    }

    public function show($id)
{
    $buku = Buku::with('kategori')->findOrFail($id);

    return view('admin.buku.show', compact('buku'));
}

   public function update(Request $request, $id)
{
    $request->validate([
        'kategori_id' => 'required|exists:kategoris,id',
        'judul_buku' => 'required',
        'pengarang' => 'required',
        'penerbit' => 'required',
        'tahun_terbit' => 'required|digits:4',
        'kondisi' => 'required|in:baik,rusak',
        'stok' => 'required|integer',
        'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $buku = Buku::findOrFail($id);

    $data = $request->only([
        'kategori_id',
        'judul_buku',
        'pengarang',
        'penerbit',
        'tahun_terbit',
        'kondisi',
        'stok',
    ]);

    // kalau upload gambar baru
    if ($request->hasFile('gambar')) {

        // hapus gambar lama (biar ga numpuk)
        if ($buku->gambar && Storage::disk('public')->exists($buku->gambar)) {
            Storage::disk('public')->delete($buku->gambar);
        }

        $data['gambar'] = $request->file('gambar')->store('buku', 'public');
    }

    $buku->update($data);

    return redirect()->route('admin.buku.index')
        ->with('success', 'Buku berhasil diupdate');
}

    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();

        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil dihapus');
    }

    public function detail($id)
{
    $buku = Buku::with('kategori')->findOrFail($id);

    return view('user.detail', compact('buku'));
}
}