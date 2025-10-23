<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Nilai Siswa') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-4">
                        <p><strong>Siswa:</strong> {{ $nilai->siswa->nama }} (NIS: {{ $nilai->siswa->nis }})</p>
                        <p><strong>Kelas:</strong> {{ $nilai->siswa->kelas }}</p>
                        <p><strong>Mata Pelajaran:</strong> {{ $nilai->mataPelajaran->nama_mapel }}</p>
                        <p><strong>Nilai:</strong> {{ $nilai->nilai }}</p>
                        <p><strong>Semester:</strong> {{ $nilai->semester }}</p>
                        <p><strong>Tahun Ajaran:</strong> {{ $nilai->tahun_ajaran }}</p>
                    </div>
                    <div class="mt-6">
                        <a href="{{ route('nilai.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 focus:bg-gray-300 active:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Kembali ke Daftar Nilai') }}
                        </a>
                        @if(Auth::user()->role === 'admin')
                        <a href="{{ route('nilai.edit', $nilai->id) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 ms-2">
                            {{ __('Edit Nilai') }}
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>