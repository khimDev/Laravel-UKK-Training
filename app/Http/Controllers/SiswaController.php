<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function profil()
    {
        $nama = "Andre Suhendra";
        $jurusan = "Rekayasa Perangkat Lunak";
        $role = "Backend Developer";
        return view('profile', compact('nama', 'jurusan', 'role'));
    }

    public function daftar()
    {
        $siswa = ['Andre Suhendra', 'Rizky Pratama', 'Dewi Lestari', 'Budi Santoso'];
        return view('daftar', compact('siswa'));
    }

    //CRUD Method for siswa
    //1. READ: Tampilkan semua data siswa
    public function index()
    {
        $siswas = Siswa::all();
        return view('siswa.index', compact('siswas'));
    }

    //2. CREATE (form): Tampilkan halaman form tambah
    public function create()
    {
        return view('siswa.create');
    }

    //3. CREATE (proses): Validasi & simpan ke database
    public function store(Request $request)
    {
        $request->validate([
            'nis'     => 'required|unique:siswas,nis',
            'nama'    => 'required',
            'jurusan' => 'required',
        ]);

        Siswa::create($request->all());

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    //4. UPDATE (form): Tampilkan form edit dengan data lama
    public function edit(Siswa $siswa)
    {
        return view('siswa.edit', compact('siswa'));
    }

    //5. UPDATE (Proses): Validasi & Simpan perubahan
    public function update(Request $request, Siswa $siswa)
    {
        $request->validate([
            'nis' => 'required|unique:siswas,nis,' . $siswa->id,
            'nama' => 'required',
            'jurusan' => 'required',
        ]);

        $siswa->update($request->all());

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui!');
    }

    //6. DELETE: Hapus data dari database
    public function destroy(Siswa $siswa)
    {
        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus!');
    }

}
