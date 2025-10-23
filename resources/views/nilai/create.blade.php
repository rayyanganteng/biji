<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Tambah Nilai Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    {{-- ✅ Notifikasi flash message --}}
                    @if (session('error'))
                        <div class="alert mb-4 p-4 bg-red-100 border border-red-400 text-red-800 rounded">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert mb-4 p-4 bg-green-100 border border-green-400 text-green-800 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- ✅ Form Input Nilai --}}
                    <form method="POST" action="{{ route('nilai.store') }}">
                        @csrf

                        {{-- Pilih Siswa --}}
                        <div class="mb-4">
                            <x-input-label for="siswa_id" :value="__('Siswa')" />
                            <select id="siswa_id" name="siswa_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="">Pilih Siswa</option>
                                @foreach($siswas as $siswa)
                                    <option value="{{ $siswa->id }}" {{ old('siswa_id') == $siswa->id ? 'selected' : '' }}>
                                        {{ $siswa->nama }} ({{ $siswa->nis }})
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('siswa_id')" class="mt-2" />
                        </div>

                        {{-- Pilih Mata Pelajaran --}}
                        <div class="mb-4">
                            <x-input-label for="mata_pelajaran_id" :value="__('Mata Pelajaran')" />
                            <select id="mata_pelajaran_id" name="mata_pelajaran_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="">Pilih Mata Pelajaran</option>
                                @foreach($mataPelajarans as $mapel)
                                    <option value="{{ $mapel->id }}" {{ old('mata_pelajaran_id') == $mapel->id ? 'selected' : '' }}>
                                        {{ $mapel->nama_mapel }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('mata_pelajaran_id')" class="mt-2" />
                        </div>

                        {{-- Nilai --}}
                        <div class="mb-4">
                            <x-input-label for="nilai" :value="__('Nilai')" />
                            <x-text-input id="nilai" class="block mt-1 w-full" type="number" name="nilai" :value="old('nilai')" required min="0" max="100" />
                            <x-input-error :messages="$errors->get('nilai')" class="mt-2" />
                        </div>

                        {{-- Semester --}}
                        <div class="mb-4">
                            <x-input-label for="semester" :value="__('Semester')" />
                            <select id="semester" name="semester" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="">Pilih Semester</option>
                                <option value="Ganjil" {{ old('semester') == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                                <option value="Genap" {{ old('semester') == 'Genap' ? 'selected' : '' }}>Genap</option>
                            </select>
                            <x-input-error :messages="$errors->get('semester')" class="mt-2" />
                        </div>

                        {{-- Tahun Ajaran --}}
                        <div class="mb-4">
                            <x-input-label for="tahun_ajaran" :value="__('Tahun Ajaran')" />
                            <select id="tahun_ajaran" name="tahun_ajaran" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="">Pilih Tahun Ajaran</option>
                                <option value="2022/2023" {{ old('tahun_ajaran') == '2022/2023' ? 'selected' : '' }}>2022/2023</option>
                                <option value="2023/2024" {{ old('tahun_ajaran') == '2023/2024' ? 'selected' : '' }}>2023/2024</option>
                                <option value="2024/2025" {{ old('tahun_ajaran') == '2024/2025' ? 'selected' : '' }}>2024/2025</option>
                                <option value="2025/2026" {{ old('tahun_ajaran') == '2025/2026' ? 'selected' : '' }}>2025/2026</option>
                            </select>
                            <x-input-error :messages="$errors->get('tahun_ajaran')" class="mt-2" />
                        </div>

                        {{-- Tombol Simpan --}}
                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button class="ms-4">
                                {{ __('Simpan Nilai') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Optional: Auto-dismiss alert --}}
    <script>
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(el => el.remove());
        }, 3000);
    </script>
</x-app-layout>
