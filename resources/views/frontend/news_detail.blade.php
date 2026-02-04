<x-frontend-layout :page_title="$news->title">

    <div class="bg-gray-100 overflow-hidden shadow-sm sm:rounded-lg">
        {{-- Gambar Utama (Full Width) --}}
        @if($news->image_path)
            <div class="w-full h-96 bg-gray-200">
                <img src="{{ Storage::url($news->image_path) }}" alt="{{ $news->title }}" class="w-full h-full object-cover">
            </div>
        @endif

        <div class="p-6 md:p-12 text-gray-900 max-w-4xl mx-auto">

            {{-- INFO META BERITA --}}
            <div class="mb-6 grid grid-cols-1 sm:grid-cols-2 gap-4">

                {{-- KATEGORI --}}
                <div class="bg-gray-50 border rounded-lg p-4">
                    <p class="text-xs text-gray-500 font-semibold uppercase mb-1">
                        Kategori
                    </p>

                    @if($news->category)
                        <p class="text-sm font-bold text-indigo-700">
                            {{ $news->category->name }}
                        </p>
                    @else
                        <p class="text-sm font-semibold text-gray-500">
                            Tanpa Kategori
                        </p>
                    @endif
                </div>

                {{-- TANGGAL PUBLIKASI --}}
                <div class="bg-gray-50 border rounded-lg p-4">
                    <p class="text-xs text-gray-500 font-semibold uppercase mb-1">
                        Tanggal Publikasi
                    </p>
                    <p class="text-sm font-bold text-gray-700">
                        {{ $news->created_at->format('d F Y, H:i') }} WITA
                    </p>
                </div>

            </div>

            {{-- Judul Berita --}}
            <h1 class="text-3xl md:text-5xl font-bold mb-8 text-gray-900 leading-tight">
                {{ $news->title }}
            </h1>

            {{-- Isi Berita (Render HTML dari CKEditor) --}}
            <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                {!! $news->content !!}
            </div>

            {{-- Di bagian bawah isi berita --}}
            {{-- Ganti $news->attachment menjadi $news->attachment_path --}}
            @if($news->attachment_path)
                <div class="mt-8 p-4 bg-gray-50 border-l-4 border-indigo-500 rounded flex justify-between items-center shadow-sm">
                    <div>
                        <h4 class="text-sm font-bold text-gray-900 uppercase">Dokumen Pendukung</h4>
                        <p class="text-xs text-gray-500">Tersedia file lampiran untuk berita ini.</p>
                    </div>
                    {{-- Gunakan Storage::url untuk konsistensi dengan gambar utama --}}
                    <a href="{{ Storage::url($news->attachment_path) }}" 
                       target="_blank" 
                       class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-xs font-bold rounded hover:bg-indigo-700 transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        DOWNLOAD FILE
                    </a>
                </div>
            @endif

            {{-- Tombol Kembali --}}
            <div class="mt-12 pt-8 border-t">
                <a href="{{ route('beranda') }}" class="text-indigo-600 hover:text-indigo-800 font-semibold">
                    &larr; Kembali ke Beranda
                </a>
            </div>

        </div>
    </div>

</x-frontend-layout>
