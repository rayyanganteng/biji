<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Raport Siswa') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{-- Informasi Siswa --}}
                    <h3 class="text-lg font-semibold mb-4">Raport untuk: {{ $siswa->nama }} (NIS: {{ $siswa->nis }})</h3>
                    <p class="mb-2">Kelas: {{ $siswa->kelas }}</p>
                    <p class="mb-4">Tahun Ajaran: {{ $tahunAjaran }}, Semester: {{ $semester }}</p>
{{-- Form Pilih Tahun Ajaran dan Semester --}}
<form method="GET" action="{{ route('nilai.raport', ['siswa' => $siswa->id]) }}" class="mb-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
        <div>
            <label for="tahun_ajaran" class="block text-sm font-medium text-gray-700">Tahun Ajaran</label>
            <input type="text" name="tahun_ajaran" id="tahun_ajaran"
                   value="{{ request('tahun_ajaran', $tahunAjaran) }}"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" 
                   placeholder="Contoh: 2024/2025">
        </div>

        <div>
            <label for="semester" class="block text-sm font-medium text-gray-700">Semester</label>
            <select name="semester" id="semester"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                 <option value="Ganjil" {{ old('semester') == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                                <option value="Genap" {{ old('semester') == 'Genap' ? 'selected' : '' }}>Genap</option>
                        </select>
        </div>

        <div>
            <button type="submit"
                    class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-white text-sm uppercase hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Tampilkan Nilai
            </button>
        </div>
    </div>
</form>

                    {{-- Tombol Ekspor PDF --}}
                    <div class="mb-6 flex justify-end">
                        <a href="{{ route('nilai.export.pdf', ['siswa' => $siswa->id, 'semester' => $semester, 'tahun_ajaran' => $tahunAjaran]) }}"
                           class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Ekspor ke PDF') }}
                        </a>
                    </div>
                    {{-- Akhir Tombol Ekspor PDF --}}

                    {{-- Tabel Nilai --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Mata Pelajaran
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Nilai
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($nilais as $nilai)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $nilai->mataPelajaran->nama_mapel }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $nilai->nilai }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                            Tidak ada data nilai untuk semester ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 text-right text-lg font-bold">
                        Rata-rata Nilai: {{ number_format($rataRata, 2) }}
                    </div>

                    {{-- Tombol Kembali --}}
                    <div class="mt-6">
                        <a href="{{ url()->previous() }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 focus:bg-gray-300 active:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Kembali') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
