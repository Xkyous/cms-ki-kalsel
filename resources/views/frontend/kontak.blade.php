{{-- resources/views/frontend/kontak.blade.php --}}

<x-app-layout>
    {{-- Menggunakan komponen layout yang Anda gunakan (asumsi <x-app-layout>) --}}
    
    {{-- Tentukan judul halaman --}}
    @section('page_title', 'Kontak Kami')
    
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6 border-b pb-2">Kontak Kami</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            {{-- Informasi Kontak --}}
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-xl font-semibold text-blue-700 mb-4">Alamat dan Telepon</h2>
                <p class="mb-3">
                    **Alamat Kantor:**<br>
                    Jalan Dharma Praja II No.2 Kawasan Perkantoran Pemerintah Provinsi Kalimantan Selatan, Gedung Dinas Komunikasi & Informatika Provinsi Kalimantan Selatan
                </p>
                <p class="mb-3">
                    **Email:**<br>
                    <a href="mailto:komisiinformasikalselprov@gmail.com" class="text-red-600 hover:underline">komisiinformasikalselprov@gmail.com</a>
                </p>
                <p>
                    **Kontak Person:**<br>
                    Reza (0853 4565 6665)
                </p>
            </div>

            {{-- Formulir Kontak (Opsional) --}}
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-xl font-semibold text-blue-700 mb-4">Kirim Pesan</h2>
                {{-- Di sini Anda bisa menempatkan form kontak Laravel Anda, misalnya: --}}
                <p class="text-sm text-gray-600">Formulir Kontak (dapat ditambahkan belakangan dengan Logic Controller)</p>
            </div>
            
            {{-- Peta Lokasi (Sama dengan yang ada di Footer) --}}
            <div class="md:col-span-2 bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-xl font-semibold text-blue-700 mb-4">Lokasi Kami</h2>
                 <div class="w-full h-96 bg-gray-200 rounded-lg overflow-hidden shadow-inner">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15933.26521743419!2d114.8250085!3d-3.4471191!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2de6751c140c8365%3A0x67a3a82e4e16d475!2sDinas%20Komunikasi%20dan%20Informatika%20Provinsi%20Kalimantan%20Selatan!5e0!3m2!1sid!2sid!4v1701350800000!5m2!1sid!2sid" 
                        width="100%" 
                        height="100%" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>