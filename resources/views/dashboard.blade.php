<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Ubah bg-white menjadi warna gelap, dan text-gray-900 menjadi text-white --}}
            <div class="bg-blue-900 overflow-hidden shadow-sm sm:rounded-lg"> {{-- Mengubah bg-blue-800 menjadi bg-blue-900 --}}
                <div class="p-6 text-white"> {{-- Ubah text-gray-900 ke text-white --}}
                    <h3>Selamat Datang di Aplikasi Nilai & Raport Online "Biji"!</h3>
                    <p class="mt-2">
                        Ini adalah halaman dashboard Anda. Di sini Anda bisa melihat ringkasan informasi
                        atau mengakses fitur-fitur utama aplikasi.
                    </p>
                    <p class="mt-2">
                        Gunakan menu navigasi di atas untuk mengelola data siswa, mata pelajaran, dan nilai.
                    </p>
                    @if(Auth::user()->role === 'admin')
                        <p class="mt-4 text-green-300">Anda masuk sebagai Administrator.</p> {{-- Sesuaikan warna teks untuk admin --}}
                    @else
                        <p class="mt-4 text-blue-300">Anda masuk sebagai Pengguna Biasa.</p> {{-- Sesuaikan warna teks untuk pengguna biasa --}}
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
