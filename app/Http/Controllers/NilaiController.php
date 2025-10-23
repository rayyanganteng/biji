<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class NilaiController extends Controller
{
    public function index(Request $request)
    {
        $query = Nilai::with(['siswa', 'mataPelajaran']);

        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->whereHas('siswa', function ($q) use ($searchTerm) {
                $q->where('nama', 'like', '%' . $searchTerm . '%')
                  ->orWhere('nis', 'like', '%' . $searchTerm . '%');
            })->orWhereHas('mataPelajaran', function ($q) use ($searchTerm) {
                $q->where('nama_mapel', 'like', '%' . $searchTerm . '%')
                  ->orWhere('kode_mapel', 'like', '%' . $searchTerm . '%');
            });
        }

        if ($request->has('semester') && $request->semester != '') {
            $query->where('semester', $request->semester);
        }

        if ($request->has('tahun_ajaran') && $request->tahun_ajaran != '') {
            $query->where('tahun_ajaran', $request->tahun_ajaran);
        }

        $nilais = $query->latest()->paginate(10);
        $semesters = Nilai::select('semester')->distinct()->pluck('semester');
        $tahunAjarans = Nilai::select('tahun_ajaran')->distinct()->pluck('tahun_ajaran');

        return view('nilai.index', compact('nilais', 'semesters', 'tahunAjarans'));
    }

    public function create()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $siswas = Siswa::all();
        $mataPelajarans = MataPelajaran::all();

        return view('nilai.create', compact('siswas', 'mataPelajarans'));
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajarans,id',
            'nilai' => 'required|integer|min:0|max:100',
            'semester' => 'required|string|max:255',
            'tahun_ajaran' => 'required|string|max:255',
        ]);

        // ✅ Cek duplikat
        $exists = Nilai::where('siswa_id', $request->siswa_id)
            ->where('mata_pelajaran_id', $request->mata_pelajaran_id)
            ->where('semester', $request->semester)
            ->where('tahun_ajaran', $request->tahun_ajaran)
            ->exists();

        if ($exists) {
            return redirect()->back()->withInput()->with('error', 'Data nilai untuk kombinasi tersebut sudah ada.');
        }

        Nilai::create($request->all());

        return redirect()->route('nilai.index')->with('success', 'Nilai berhasil ditambahkan!');
    }

    public function show(Nilai $nilai)
    {
        if (Auth::user()->role !== 'admin' && (!Auth::user()->siswa || Auth::user()->siswa->id !== $nilai->siswa->id)) {
            abort(403, 'Unauthorized access.');
        }

        return view('nilai.show', compact('nilai'));
    }

    public function edit(Nilai $nilai)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $siswas = Siswa::all();
        $mataPelajarans = MataPelajaran::all();

        return view('nilai.edit', compact('nilai', 'siswas', 'mataPelajarans'));
    }

    public function update(Request $request, Nilai $nilai)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajarans,id',
            'nilai' => 'required|integer|min:0|max:100',
            'semester' => 'required|string|max:255',
            'tahun_ajaran' => 'required|string|max:255',
        ]);

        $nilai->update($request->all());

        return redirect()->route('nilai.index')->with('success', 'Nilai berhasil diperbarui!');
    }

    public function destroy(Nilai $nilai)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $nilai->delete();

        return redirect()->route('nilai.index')->with('success', 'Nilai berhasil dihapus!');
    }

    public function raport(Siswa $siswa, Request $request)
    {
        $semester = $request->input('semester', 'Ganjil');
        $tahunAjaran = $request->input('tahun_ajaran', '2023/2024');

        $nilais = Nilai::where('siswa_id', $siswa->id)
                        ->where('semester', $semester)
                        ->where('tahun_ajaran', $tahunAjaran)
                        ->with('mataPelajaran')
                        ->get();

        $rataRata = $nilais->avg('nilai');

        return view('nilai.raport', compact('siswa', 'nilais', 'semester', 'tahunAjaran', 'rataRata'));
    }

    public function myRaport(Request $request)
    {
        if (Auth::user()->role !== 'user') {
            abort(403, 'This page is for students only.');
        }

        if (!Auth::user()->siswa) {
            abort(404, 'Your account is not linked to any student data.');
        }

        $siswa = Auth::user()->siswa;

        $semester = $request->input('semester', 'Ganjil');
        $tahunAjaran = $request->input('tahun_ajaran', '2023/2024');

        $nilais = Nilai::where('siswa_id', $siswa->id)
                        ->where('semester', $semester)
                        ->where('tahun_ajaran', $tahunAjaran)
                        ->with('mataPelajaran')
                        ->get();

        $rataRata = $nilais->avg('nilai');

        return view('nilai.raport', compact('siswa', 'nilais', 'semester', 'tahunAjaran', 'rataRata'));
    }

    public function exportPdfRaport(Siswa $siswa, Request $request)
    {
        $semester = $request->input('semester', 'Ganjil');
        $tahunAjaran = $request->input('tahun_ajaran', '2023/2024');

        $nilais = Nilai::where('siswa_id', $siswa->id)
                        ->where('semester', $semester)
                        ->where('tahun_ajaran', $tahunAjaran)
                        ->with('mataPelajaran')
                        ->get();

        $rataRata = $nilais->avg('nilai');

        $pdf = Pdf::loadView('nilai.raport_pdf', compact('siswa', 'nilais', 'semester', 'tahunAjaran', 'rataRata'));

        return $pdf->download('raport_' . $siswa->nis . '_' . $semester . '_' . str_replace('/', '-', $tahunAjaran) . '.pdf');
    }
}
