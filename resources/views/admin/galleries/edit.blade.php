<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Galeri
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-2xl p-6">

                {{-- Error --}}
                @if ($errors->any())
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                        <strong class="font-semibold">Terjadi kesalahan:</strong>
                        <ul class="mt-2 list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.galleries.update', $gallery) }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Judul --}}
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700">
                            Judul Foto / Video
                        </label>
                        <input type="text"
                               name="title"
                               value="{{ old('title', $gallery->title) }}"
                               class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm
                                      focus:ring-indigo-500 focus:border-indigo-500"
                               required>
                    </div>

                    {{-- Kategori --}}
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700">
                            Kategori
                        </label>
                        <select name="category_id"
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm
                                       focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">-- Tanpa Kategori --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $gallery->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <p class="text-xs text-gray-500 mt-1">
                            Kategori ini sama dengan kategori pada berita.
                        </p>
                    </div>

                    {{-- Preview File --}}
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700">
                            File Saat Ini
                        </label>
                        <div class="mt-2 p-3 border rounded-lg bg-gray-50">
                            @php
                                $ext = pathinfo($gallery->image_path, PATHINFO_EXTENSION);
                                $isVideo = in_array(strtolower($ext), ['mp4', 'webm', 'ogg']);
                            @endphp

                            @if ($isVideo)
                                <video src="{{ Storage::url($gallery->image_path) }}"
                                       class="h-40 rounded-lg"
                                       controls></video>
                            @else
                                <img src="{{ Storage::url($gallery->image_path) }}"
                                     class="h-40 rounded-lg object-cover">
                            @endif
                        </div>
                    </div>

                    {{-- Ganti File --}}
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700">
                            Ganti File (Opsional)
                        </label>
                        <input type="file"
                               name="image"
                               class="mt-1 block w-full border border-gray-300 rounded-lg p-2
                                      focus:ring-indigo-500 focus:border-indigo-500">
                        <p class="text-xs text-gray-500 mt-1">
                            Kosongkan jika tidak ingin mengganti file
                        </p>
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700">
                            Deskripsi (Opsional)
                        </label>
                        <textarea name="description"
                                  rows="3"
                                  class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm
                                         focus:ring-indigo-500 focus:border-indigo-500"
                                  placeholder="Deskripsi singkat kegiatan">{{ old('description', $gallery->description) }}</textarea>
                    </div>

                    {{-- Aksi --}}
                    <div class="flex justify-end gap-3">
                        <a href="{{ route('admin.galleries.index') }}"
                           class="px-5 py-2.5 bg-gray-100 text-gray-700 rounded-lg
                                  hover:bg-gray-200 transition">
                            Batal
                        </a>
                        <button type="submit"
                                class="px-5 py-2.5 bg-indigo-600 text-white rounded-lg
                                       hover:bg-indigo-700 shadow transition">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
