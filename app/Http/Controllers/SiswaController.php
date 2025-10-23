<?php

namespace App\Http\Controllers;

use App\Models\Siswa; // Import model Siswa
use Illuminate\Http\Request;
use App\Models\Kelas; // Pastikan model Kelas sudah ada dan diimport
use Illuminate\Support\Facades\Auth; // Import Auth

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
 public function index(Request $request)
    {
        // Mendapatkan daftar kelas unik untuk dropdown
        $kelas = Siswa::select('kelas')->distinct()->get();

        $query = Siswa::query();

        // 🟢 Ini adalah logika yang memfilter data
        if ($request->has('kelas') && $request->kelas != '') {
            $query->where('kelas', $request->kelas);
        }

        // 🟡 Query database dijalankan setelah filter diterapkan
        $siswas = $query->paginate(10);

        return view('siswa.index', compact('siswas', 'kelas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Tetap hanya admin yang bisa menambah siswa
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        return view('siswa.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Tetap hanya admin yang bisa menyimpan siswa baru
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'nama' => 'required|string|max:255',
            'nis' => 'required|string|max:255|unique:siswas,nis', // NIS harus unik
            'kelas' => 'required|string|max:255',
        ]);

        Siswa::create($request->all());

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Siswa $siswa)
    {
        // Tetap hanya admin yang bisa melihat detail siswa
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }
        return view('siswa.show', compact('siswa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Siswa $siswa)
    {
        // Tetap hanya admin yang bisa mengedit siswa
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        return view('siswa.edit', compact('siswa'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Siswa $siswa)
    {
        // Tetap hanya admin yang bisa memperbarui siswa
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'nama' => 'required|string|max:255',
            'nis' => 'required|string|max:255|unique:siswas,nis,'.$siswa->id, // NIS unik, kecuali untuk dirinya sendiri
            'kelas' => 'required|string|max:255',
        ]);

        $siswa->update($request->all());

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Siswa $siswa)
    {
        // Tetap hanya admin yang bisa menghapus siswa
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        $siswa->delete();
        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus!');
    }
}
