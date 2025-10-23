<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran; // Import model MataPelajaran
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Import Auth

class MataPelajaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Hapus baris ini untuk mengizinkan user biasa melihat daftar mata pelajaran:
        // if (Auth::user()->role !== 'admin') {
        //     abort(403, 'Unauthorized access.');
        // }

        $mataPelajaran = MataPelajaran::latest()->paginate(10); // Ambil semua mata pelajaran dengan paginasi
        return view('mata_pelajaran.index', compact('mataPelajaran'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Tetap hanya admin yang bisa menambah mata pelajaran
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        return view('mata_pelajaran.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Tetap hanya admin yang bisa menyimpan mata pelajaran baru
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'nama_mapel' => 'required|string|max:255|unique:mata_pelajarans,nama_mapel', // Nama mapel harus unik
            'kode_mapel' => 'required|string|max:255|unique:mata_pelajarans,kode_mapel', // Kode mapel harus unik
        ]);

        MataPelajaran::create($request->all());

        return redirect()->route('mata_pelajaran.index')->with('success', 'Mata pelajaran berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(MataPelajaran $mataPelajaran)
    {
        // Tetap hanya admin yang bisa melihat detail mata pelajaran
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }
        return view('mata_pelajaran.show', compact('mataPelajaran'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MataPelajaran $mataPelajaran)
    {
        // Tetap hanya admin yang bisa mengedit mata pelajaran
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        return view('mata_pelajaran.edit', compact('mataPelajaran'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MataPelajaran $mataPelajaran)
    {
        // Tetap hanya admin yang bisa memperbarui mata pelajaran
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'nama_mapel' => 'required|string|max:255|unique:mata_pelajarans,nama_mapel,'.$mataPelajaran->id, // Nama unik, kecuali dirinya sendiri
            'kode_mapel' => 'required|string|max:255|unique:mata_pelajarans,kode_mapel,'.$mataPelajaran->id, // Kode unik, kecuali dirinya sendiri
        ]);

        $mataPelajaran->update($request->all());

        return redirect()->route('mata_pelajaran.index')->with('success', 'Mata pelajaran berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MataPelajaran $mataPelajaran)
    {
        // Tetap hanya admin yang bisa menghapus mata pelajaran
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        $mataPelajaran->delete();
        return redirect()->route('mata_pelajaran.index')->with('success', 'Mata pelajaran berhasil dihapus!');
    }
}
