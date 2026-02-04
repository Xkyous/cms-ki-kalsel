<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Agenda') }}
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

            {{-- ================= FILTER AGENDA ================= --}}
            <form method="GET" class="bg-white p-4 rounded-lg shadow mb-8">
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">

                    {{-- CARI JUDUL --}}
                    <div>
                        <label class="text-sm text-gray-600">Judul</label>
                        <input type="text" name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari judul agenda..."
                               class="w-full mt-1 rounded-md border-gray-300">
                    </div>

                    {{-- TANGGAL --}}
                    <div>
                        <label class="text-sm text-gray-600">Tanggal</label>
                        <input type="date" name="tanggal"
                               value="{{ request('tanggal') }}"
                               class="w-full mt-1 rounded-md border-gray-300">
                    </div>

                    {{-- BULAN --}}
                    <div>
                        <label class="text-sm text-gray-600">Bulan</label>
                        <select name="bulan" class="w-full mt-1 rounded-md border-gray-300">
                            <option value="">-- Semua --</option>
                            @for ($i = 1; $i <= 12; $i++)
                                <option value="{{ $i }}" {{ request('bulan') == $i ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    {{-- TAHUN --}}
                    <div>
                        <label class="text-sm text-gray-600">Tahun</label>
                        <select name="tahun" class="w-full mt-1 rounded-md border-gray-300">
                            <option value="">-- Semua --</option>
                            @for ($year = now()->year; $year >= now()->year - 5; $year--)
                                <option value="{{ $year }}" {{ request('tahun') == $year ? 'selected' : '' }}>
                                    {{ $year }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    {{-- BUTTON --}}
                    <div class="flex gap-2">
                        <button class="bg-indigo-600 text-white px-4 py-2 rounded-md w-full hover:bg-indigo-700">
                            Filter
                        </button>
                        <a href="{{ route('admin.agendas.index') }}"
                           class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md w-full text-center">
                            Reset
                        </a>
                    </div>

                </div>
            </form>

            {{-- ================= CARD ================= --}}
            <div class="bg-white rounded-lg shadow p-6">

                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Manajemen Agenda
                    </h3>

                    <div class="flex gap-2">
                        {{-- EXPORT PDF --}}
                        <a href="{{ route('admin.agendas.export.pdf', request()->query()) }}"
                            class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                                Export PDF
                        </a>

                    
                        {{-- TAMBAH AGENDA --}}
                        <a href="{{ route('admin.agendas.create') }}"
                           class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                            + Tambah Agenda
                        </a>
                    </div>
                </div>


                {{-- ================= AGENDA KOMISIONER ================= --}}
                <h4 class="font-semibold mb-3 border-b pb-2">Agenda Komisioner</h4>

                <div class="overflow-x-auto mb-10">
                    <table class="min-w-full border divide-y">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-6 py-3">Judul</th>
                                <th class="px-6 py-3">Waktu</th>
                                <th class="px-6 py-3">Lokasi</th>
                                <th class="px-6 py-3 text-center">File / Gambar</th>
                                <th class="px-6 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse ($agendaKomisioner as $agenda)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">{{ $agenda->title }}</td>
                                <td class="px-6 py-4">{{ $agenda->start_time->format('d M Y, H:i') }}</td>
                                <td class="px-6 py-4">{{ $agenda->location }}</td>

                                {{-- FILE --}}
                                <td class="px-6 py-4 text-center">
                                    @if ($agenda->file_path)
                                        @php $ext = pathinfo($agenda->file_path, PATHINFO_EXTENSION); @endphp
                                        @if (in_array(strtolower($ext), ['jpg','jpeg','png']))
                                            <a href="{{ asset('storage/'.$agenda->file_path) }}" target="_blank">
                                                <img src="{{ asset('storage/'.$agenda->file_path) }}"
                                                     class="h-12 mx-auto rounded shadow">
                                            </a>
                                        @else
                                            <a href="{{ asset('storage/'.$agenda->file_path) }}"
                                               target="_blank"
                                               class="text-indigo-600 underline text-sm">
                                                Lihat File
                                            </a>
                                        @endif
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>

                                {{-- AKSI --}}
                                <td class="px-6 py-4 text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('admin.agendas.edit', $agenda->id) }}"
                                           class="bg-yellow-500 text-white px-3 py-1 rounded text-sm">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.agendas.destroy', $agenda->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus agenda ini?')">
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
                                    Tidak ada agenda komisioner
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- ================= JADWAL SIDANG ================= --}}
                <h4 class="font-semibold mb-3 border-b pb-2">Jadwal Sidang</h4>

                <div class="overflow-x-auto">
                    <table class="min-w-full border divide-y">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-6 py-3">Judul</th>
                                <th class="px-6 py-3">Waktu</th>
                                <th class="px-6 py-3">Lokasi</th>
                                <th class="px-6 py-3 text-center">File / Gambar</th>
                                <th class="px-6 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse ($jadwalSidang as $agenda)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">{{ $agenda->title }}</td>
                                <td class="px-6 py-4">{{ $agenda->start_time->format('d M Y, H:i') }}</td>
                                <td class="px-6 py-4">{{ $agenda->location }}</td>

                                <td class="px-6 py-4 text-center">
                                    @if ($agenda->file_path)
                                        @php $ext = pathinfo($agenda->file_path, PATHINFO_EXTENSION); @endphp
                                        @if (in_array(strtolower($ext), ['jpg','jpeg','png']))
                                            <a href="{{ asset('storage/'.$agenda->file_path) }}" target="_blank">
                                                <img src="{{ asset('storage/'.$agenda->file_path) }}"
                                                     class="h-12 mx-auto rounded shadow">
                                            </a>
                                        @else
                                            <a href="{{ asset('storage/'.$agenda->file_path) }}"
                                               target="_blank"
                                               class="text-indigo-600 underline text-sm">
                                                Lihat File
                                            </a>
                                        @endif
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('admin.agendas.edit', $agenda->id) }}"
                                           class="bg-yellow-500 text-white px-3 py-1 rounded text-sm">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.agendas.destroy', $agenda->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus agenda ini?')">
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
                                    Tidak ada jadwal sidang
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
