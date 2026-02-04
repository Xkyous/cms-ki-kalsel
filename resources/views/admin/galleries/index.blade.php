<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kelola Galeri
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Alert --}}
            @if (session('success'))
                <div class="mb-6 flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M5 13l4 4L19 7" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow rounded-2xl p-6">

                {{-- Header --}}
                <div class="flex flex-col md:flex-row justify-between md:items-center gap-4 mb-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">
                            Galeri Dokumentasi
                        </h3>
                        <p class="text-sm text-gray-500">
                            Menggunakan kategori yang sama dengan berita
                        </p>
                    </div>

                    <a href="{{ route('admin.galleries.create') }}"
                       class="inline-flex items-center gap-2 bg-indigo-600 text-white px-5 py-2.5 rounded-xl hover:bg-indigo-700 shadow transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Galeri
                    </a>
                </div>

                {{-- Grid --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @forelse ($galleries as $gallery)
                        <div class="group bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition">

                            {{-- Thumbnail --}}
                            <div class="relative">
                                <img src="{{ Storage::url($gallery->image_path) }}"
                                     class="w-full h-48 object-cover"
                                     alt="{{ $gallery->title }}">

                                {{-- Badge kategori --}}
                                <span class="absolute top-3 left-3 text-xs font-medium px-3 py-1 rounded-full
                                    {{ $gallery->category
                                        ? 'bg-indigo-100 text-indigo-700'
                                        : 'bg-gray-100 text-gray-500' }}">
                                    {{ $gallery->category->name ?? 'Tanpa Kategori' }}
                                </span>

                                {{-- Action --}}
                                <div class="absolute top-3 right-3 flex gap-2 opacity-0 group-hover:opacity-100 transition">

                                    {{-- Edit --}}
                                    <a href="{{ route('admin.galleries.edit', $gallery) }}"
                                       class="bg-white p-2 rounded-full shadow hover:bg-indigo-50 text-indigo-600">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                        </svg>
                                    </a>

                                    {{-- Delete --}}
                                    <form action="{{ route('admin.galleries.destroy', $gallery) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin hapus galeri ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="bg-white p-2 rounded-full shadow hover:bg-red-50 text-red-600">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m2 0H7m3-4h4a1 1 0 011 1v1H9V4a1 1 0 011-1z"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>

                            {{-- Info --}}
                            <div class="p-4">
                                <h4 class="font-semibold text-gray-800 truncate">
                                    {{ $gallery->title }}
                                </h4>
                                <p class="text-xs text-gray-500 mt-1">
                                    {{ $gallery->created_at->translatedFormat('d F Y') }}
                                </p>
                            </div>

                        </div>
                    @empty
                        <div class="col-span-full text-center py-16 border-2 border-dashed rounded-xl text-gray-500">
                            <p class="font-semibold">Belum ada galeri</p>
                            <p class="text-sm">Silakan tambahkan dokumentasi kegiatan</p>
                        </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                <div class="mt-8">
                    {{ $galleries->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
