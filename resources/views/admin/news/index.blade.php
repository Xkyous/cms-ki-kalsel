<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Berita') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- FLASH MESSAGE --}}
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- ================= FILTER BERITA ================= --}}
            <form method="GET" class="bg-white p-4 rounded-lg shadow mb-8">
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">

                    {{-- SEARCH --}}
                    <div>
                        <label class="text-sm text-gray-600">Judul</label>
                        <input type="text" name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari judul berita..."
                               class="w-full mt-1 rounded-md border-gray-300">
                    </div>

                    {{-- TANGGAL --}}
                    <div>
                        <label class="text-sm text-gray-600">Tanggal</label>
                        <input type="date" name="date"
                               value="{{ request('date') }}"
                               class="w-full mt-1 rounded-md border-gray-300">
                    </div>

                    {{-- BULAN --}}
                    <div>
                        <label class="text-sm text-gray-600">Bulan</label>
                        <select name="month" class="w-full mt-1 rounded-md border-gray-300">
                            <option value="">-- Semua --</option>
                            @for ($i = 1; $i <= 12; $i++)
                                <option value="{{ $i }}" {{ request('month') == $i ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    {{-- TAHUN --}}
                    <div>
                        <label class="text-sm text-gray-600">Tahun</label>
                        <select name="year" class="w-full mt-1 rounded-md border-gray-300">
                            <option value="">-- Semua --</option>
                            @for ($year = now()->year; $year >= now()->year - 5; $year--)
                                <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                                    {{ $year }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    {{-- BUTTON --}}
                    <div class="flex gap-2">
                        <button
                            class="bg-indigo-600 text-white px-4 py-2 rounded-md w-full hover:bg-indigo-700">
                            Filter
                        </button>
                        <a href="{{ route('admin.news.index') }}"
                           class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md w-full text-center">
                            Reset
                        </a>
                    </div>
                </div>
            </form>

            {{-- ================= CARD ================= --}}
            <div class="bg-white rounded-lg shadow p-6">

                {{-- HEADER CARD --}}
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Manajemen Berita
                    </h3>

                    <div class="flex gap-2">
                        {{-- EXPORT PDF --}}
                        <a href="{{ route('admin.news.export.pdf', request()->query()) }}"
                            class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                                Export PDF
                        </a>




                        {{-- TAMBAH --}}
                        <a href="{{ route('admin.news.create') }}"
                           class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                            + Tulis Berita
                        </a>
                    </div>
                </div>

                {{-- ================= TABLE BERITA ================= --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full border divide-y">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-6 py-3 w-24">Gambar</th>
                                <th class="px-6 py-3">Judul</th>
                                <th class="px-6 py-3">Kategori</th>
                                <th class="px-6 py-3">Tanggal</th>
                                <th class="px-6 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse ($news as $item)
                            <tr class="hover:bg-gray-50">
                                {{-- GAMBAR --}}
                                <td class="px-6 py-4">
                                    @if ($item->image_path)
                                        <img src="{{ Storage::url($item->image_path) }}"
                                             class="h-12 w-20 object-cover rounded shadow mx-auto">
                                    @else
                                        <div class="h-12 w-20 bg-gray-100 flex items-center justify-center text-xs text-gray-400 rounded">
                                            No Img
                                        </div>
                                    @endif
                                </td>

                                {{-- JUDUL --}}
                                <td class="px-6 py-4 font-semibold">
                                    {{ $item->title }}
                                </td>

                                {{-- KATEGORI --}}
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded bg-blue-100 text-blue-700">
                                        {{ $item->category->name ?? 'Tanpa Kategori' }}
                                    </span>
                                </td>

                                {{-- TANGGAL --}}
                                <td class="px-6 py-4">
                                    {{ $item->created_at->format('d M Y') }}
                                </td>

                                {{-- AKSI --}}
                                <td class="px-6 py-4 text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('admin.news.edit', $item->id) }}"
                                           class="bg-yellow-500 text-white px-3 py-1 rounded text-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.news.destroy', $item->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                class="bg-red-600 text-white px-3 py-1 rounded text-sm">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-6 text-gray-500">
                                    Tidak ada berita
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
