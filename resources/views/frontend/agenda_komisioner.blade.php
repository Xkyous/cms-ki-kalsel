<x-frontend-layout :page_title="$page_title">

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10">

        {{-- ================= CARD HEADER ================= --}}
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <h1 class="text-3xl font-bold text-gray-700">
                Agenda Komisioner
            </h1>
            <p class="text-gray-600 mt-1">
                Informasi agenda resmi Komisi Informasi Provinsi Kalimantan Selatan
            </p>

            {{-- FILTER PUBLIK --}}
            <form method="GET" class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="text-sm text-gray-600">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ request('tanggal') }}"
                           class="w-full mt-1 rounded-md border-gray-300">
                </div>

                <div>
                    <label class="text-sm text-gray-600">Bulan</label>
                    <select name="bulan" class="w-full mt-1 rounded-md border-gray-300">
                        <option value="">Semua</option>
                        @for ($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" {{ request('bulan') == $i ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="flex items-end gap-2">
                    <button class="bg-indigo-600 text-white px-4 py-2 rounded-md w-full hover:bg-indigo-700">
                        Filter
                    </button>
                    <a href="{{ url()->current() }}"
                       class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md w-full text-center">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        {{-- ================= LIST AGENDA ================= --}}
        <div class="bg-white rounded-xl shadow-lg p-6">
            @if ($agendas->isEmpty())
                <p class="text-center text-gray-500 py-10">
                    Belum ada agenda komisioner.
                </p>
            @else
                <div class="space-y-5">
                    @foreach ($agendas as $agenda)
                        <div class="border-l-4 border-indigo-600 bg-gray-50 p-5 rounded-lg hover:shadow transition">

                            <div class="flex justify-between items-start">
                                <h2 class="text-lg font-semibold text-indigo-700">
                                    {{ $agenda->title }}
                                </h2>

                                {{-- BADGE HARI INI --}}
                                @if ($agenda->start_time->isToday())
                                    <span class="bg-green-600 text-white text-xs px-3 py-1 rounded-full">
                                        Hari Ini
                                    </span>
                                @endif
                            </div>

                            <p class="text-sm text-gray-500 mt-2">
                                📅 {{ $agenda->start_time->translatedFormat('d F Y') }}
                                • ⏰ {{ $agenda->start_time->format('H:i') }} WITA
                            </p>

                            <p class="text-sm text-gray-500 mt-1">
                                📍 {{ $agenda->location }}
                            </p>

                            {{-- FILE / GAMBAR --}}
                            @if ($agenda->file_path)
                                <div class="mt-3">
                                    <a href="{{ asset('storage/'.$agenda->file_path) }}"
                                       target="_blank"
                                       class="text-indigo-600 text-sm underline">
                                        📎 Lihat / Unduh Lampiran
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                {{-- PAGINATION DI DALAM CARD --}}
                <div class="mt-8">
                    {{ $agendas->withQueryString()->links() }}
                </div>
            @endif
        </div>

    </div>

</x-frontend-layout>
