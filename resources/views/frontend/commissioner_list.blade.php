{{-- File: resources/views/frontend/commissioner_list.blade.php (Diperbaiki) --}}

<x-frontend-layout :page_title="$page_title">

    {{-- Tambahkan x-data untuk mengelola state Modal Gambar (Alpine.js) --}}
    {{-- PERBAIKAN: Hapus kelas bg-white, shadow-sm, dan rounded-lg dari wrapper utama --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div x-data="{ showModal: false, activeImage: '' }">

        {{-- Gunakan container untuk membatasi lebar konten dan memberikan padding horizontal --}}
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10"> 
            
            {{-- Header Halaman --}}
            <div class="border-b border-gray-200 pb-4 mb-8">
                <h1 class="text-3xl md:text-4xl font-bold text-gray-800">{{ $page_title }}</h1>
            </div>

            {{-- Intro Text --}}
            {{-- PERHATIAN: Variabel $page tidak dikirim dari controller Anda (HalamanController), jadi bagian ini mungkin error/kosong. --}}
            @if(isset($page) && $page->content)
                <div class="prose max-w-none mb-10 text-gray-600 bg-gray-50 p-6 rounded-lg border border-gray-100">
                    {!! $page->content !!}
                </div>
            @endif

            {{--
                LAYOUT FULL WIDTH (1 Kolom ke bawah)
            --}}
            <div class="space-y-8">
                @forelse ($commissioners as $commissioner)
                    <div class="flex flex-col md:flex-row bg-white border border-gray-200 rounded-xl shadow-md hover:shadow-lg transition-shadow overflow-hidden w-full"> 

                        {{-- BAGIAN FOTO (Poster) --}}
                        <div class="md:w-1/4 lg:w-1/5 bg-gray-100 relative group flex-shrink-0 cursor-pointer"
                             @click="showModal = true; activeImage = '{{ Storage::url($commissioner->photo_path) }}'">

                            <div class="h-96 md:h-full w-full relative">
                                {{-- Pastikan tidak error jika photo_path null --}}
                                @if($commissioner->photo_path)
                                <img src="{{ Storage::url($commissioner->photo_path) }}"
                                     alt="{{ $commissioner->name }}"
                                     class="absolute inset-0 w-full h-full object-cover object-top transition-transform duration-500 group-hover:scale-105 group-hover:opacity-90">
                                @else
                                <div class="absolute inset-0 w-full h-full bg-gray-200 flex items-center justify-center text-gray-400">
                                    <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L15 15m0 0l2.586-2.586a2 2 0 012.828 0L20 17m-9-9h4m-4 0v4m-5 3a7 7 0 1114 0m-7 0a7 7 0 00-7-7"></path></svg>
                                </div>
                                @endif
                                
                                {{-- Overlay icon kaca pembesar saat hover --}}
                                <div class="absolute inset-0 bg-black bg-opacity-0 flex items-center justify-center">
                                </div>
                            </div>
                        </div>

                        {{-- BAGIAN INFORMASI --}}
                        <div class="p-6 md:p-8 md:w-3/4 lg:w-4/5 flex flex-col">
                            {{-- ... (Konten Informasi Tetap Sama) ... --}}
                            <div class="mb-3">
                                <span class="inline-block py-1 px-3 rounded-md bg-red-600 text-white text-xs font-bold tracking-wider uppercase shadow-sm">
                                    Pejabat KI
                                </span>
                            </div>

                            <h3 class="text-3xl font-bold text-gray-900 mb-2 leading-tight">
                                {{ $commissioner->name }}
                            </h3>

                            <p class="text-xl font-medium text-red-600 mb-6 border-b border-gray-100 pb-4">
                                {{ $commissioner->position }}
                            </p>

                            @if ($commissioner->bio)
                                <p class="text-gray-700 text-base leading-relaxed line-clamp-4">
                                    {{ Str::limit(strip_tags($commissioner->bio), 220) }}
                                </p>
                            @endif
                            <div class="mt-6">
                                <a href="{{ route('commissioner.detail', $commissioner->slug) }}"
                                    class="inline-flex items-center mt-6 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                                        Detail Lengkap
                                </a>
                            </div>


                        </div>
                    </div>
                @empty
                    {{-- ... (Bagian Kosong Tetap Sama) ... --}}
                @endforelse
            </div>

        </div> {{-- Penutup container mx-auto --}}

    </div> {{-- Penutup x-data --}}

    {{-- MODAL POPUP GAMBAR (ALPINE.JS) --}}
    <div x-show="showModal"
         style="display: none;"
         @click.self="showModal = false" {{-- Klik di luar gambar untuk menutup modal --}}
         class="fixed inset-0 z-[9999] flex items-center justify-center bg-black bg-opacity-90 p-4 backdrop-blur-sm"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">

        {{-- Tombol Close --}}
        <button @click="showModal = false" class="absolute top-4 right-4 text-white hover:text-red-500 z-50">
            <svg class="w-10 h-10 drop-shadow-lg" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>

        {{-- Gambar Full --}}
        <div class="relative w-full h-full flex items-center justify-center">
            <img :src="activeImage"
                 class="max-w-full max-h-full object-contain rounded shadow-2xl"
                 alt="Preview">
        </div>
    </div>
    </div>
</x-frontend-layout>