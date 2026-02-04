<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tulis Berita Baru
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                {{-- Error Validation --}}
                @if ($errors->any())
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                        <ul class="list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Judul --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Judul Berita
                        </label>
                        <input type="text"
                               name="title"
                               value="{{ old('title') }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                               required>
                    </div>

                    {{-- KATEGORI MASTER (Dipakai Berita & Galeri) --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Kategori Berita
                        </label>
                        <select name="category_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>

                        <p class="mt-1 text-xs text-gray-500">
                            Kategori ini akan digunakan juga untuk galeri.
                        </p>
                    </div>

                    {{-- Gambar Utama --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Gambar Utama
                        </label>
                        <input type="file"
                               name="image"
                               class="mt-1 block w-full"
                               required>
                    </div>

                    {{-- Lampiran File --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Lampiran Dokumen (Opsional)
                        </label>
                        <input type="file"
                               name="attachment"
                               class="mt-1 block w-full border border-gray-300 rounded-md p-1 shadow-sm">
                        <p class="mt-1 text-xs text-gray-500">
                            Format: pdf, doc, docx, zip (Maks. 10MB)
                        </p>
                    </div>

                    {{-- Konten --}}
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700">
                            Isi Berita
                        </label>
                        <textarea name="content"
                                  id="content"
                                  rows="10"
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('content') }}</textarea>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                                class="bg-indigo-600 text-white px-5 py-2 rounded hover:bg-indigo-700">
                            Terbitkan Berita
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
