<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query= Buku::with('kategori')->latest();

        if ($request->filled('q')) {
        $keyword = $request->q;
        $query->where(function ($q) use ($keyword) {
            $q->where('judul', 'like', "%{$keyword}%")
              ->orWhere('kode_buku', 'like', "%{$keyword}%")
              ->orWhere('penulis', 'like', "%{$keyword}%");
            });
        }

        $bukus = $query->get();

        return view('buku.index', compact('bukus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoris = Kategori::all();
        return view('buku.create', compact('kategoris'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'kode_buku' => 'required|unique:bukus,kode_buku',
            'judul' => 'required',
            'penulis' => 'required',
            'stok' => 'required|integer',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png'
        ]);

        $data = $request->all();

        // Pengecekan apakah User mengupload file cover
        if ($request->hasFile('cover')) {
            //Menyimpan ke folder storge/app/public/covers
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        Buku::create($data);
        return redirect()->route('buku.index')->with('success', 'Data buku berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Buku $buku)
    {
        $kategoris = Kategori::all();
        return view('buku.edit', compact('buku', 'kategoris'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Buku $buku)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'kode_buku' => 'required|unique:bukus,kode_buku,' . $buku->id,
            'judul' => 'required',
            'penulis' => 'required',
            'stok' => 'required|integer',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        $data = $request->all();

        if ($request->hasFile('cover')) {
            // Menghapus cover lama biar tidak menjadi sampah
            if ($buku->cover) {
               Storage::disk('public')->delete($buku->cover);
            }
            // Simpan cover baru
            $data['cover'] = $request->file('cover')->store('covers', 'public');

        }

        $buku->update($data);
        return redirect()->route('buku.index')->with('success', 'Data Buku berhasil di update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Buku $buku)
    {
        // hapus file fotonya juga dari folder storage kalau ada
        if ($buku->cover) {
            Storage::disk('public')->delete($buku->cover);
        }

        $buku->delete();
        return redirect()->route('buku.index')->with('success', 'Buku berhasil di hapus');
    }
}
