<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Nilai') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('nilai.update', $nilai->id) }}">
                        @csrf
                        @method('PUT') {{-- Penting untuk update --}}

                        <div class="mb-4">
                            <x-input-label for="siswa_id" :value="__('Siswa')" />
                            <select id="siswa_id" name="siswa_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="">Pilih Siswa</option>
                                @foreach($siswas as $siswa)
                                    <option value="{{ $siswa->id }}" {{ old('siswa_id', $nilai->siswa_id) == $siswa->id ? 'selected' : '' }}>{{ $siswa->nama }} ({{ $siswa->nis }})</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('siswa_id')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="mata_pelajaran_id" :value="__('Mata Pelajaran')" />
                            <select id="mata_pelajaran_id" name="mata_pelajaran_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="">Pilih Mata Pelajaran</option>
                                @foreach($mataPelajarans as $mapel)
                                    <option value="{{ $mapel->id }}" {{ old('mata_pelajaran_id', $nilai->mata_pelajaran_id) == $mapel->id ? 'selected' : '' }}>{{ $mapel->nama_mapel }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('mata_pelajaran_id')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="nilai" :value="__('Nilai')" />
                            <x-text-input id="nilai" class="block mt-1 w-full" type="number" name="nilai" :value="old('nilai', $nilai->nilai)" required min="0" max="100" />
                            <x-input-error :messages="$errors->get('nilai')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="semester" :value="__('Semester')" />
                            <x-text-input id="semester" class="block mt-1 w-full" type="text" name="semester" :value="old('semester', $nilai->semester)" required />
                            <x-input-error :messages="$errors->get('semester')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="tahun_ajaran" :value="__('Tahun Ajaran')" />
                            <x-text-input id="tahun_ajaran" class="block mt-1 w-full" type="text" name="tahun_ajaran" :value="old('tahun_ajaran', $nilai->tahun_ajaran)" required placeholder="Contoh: 2023/2024" />
                            <x-input-error :messages="$errors->get('tahun_ajaran')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button class="ms-4">
                                {{ __('Perbarui Nilai') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>