<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight uppercase tracking-wider">
            {{ __('Dashboard Utama') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Welcome Message --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8 border-l-8 border-blue-600">
                <div class="p-6 text-gray-900 flex items-center justify-between">
                    <div>
                        <h3 class="text-2xl font-bold">Selamat Datang, {{ Auth::user()->name }}! 👋</h3>
                        <p class="text-gray-500 mt-1">Anda masuk sebagai Administrator Komisi Informasi Prov. Kalsel.</p>
                    </div>
                    <div class="hidden md:block">
                        <span class="text-xs font-bold bg-blue-100 text-blue-700 px-3 py-1 rounded-full uppercase">
                            Sistem Informasi Aktif
                        </span>
                    </div>
                </div>
            </div>

            {{-- Statistik Ringkas (Cards) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                
                {{-- Card Kelola Halaman --}}
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase">Total Halaman</p>
                            <h4 class="text-3xl font-bold text-gray-800 mt-1">{{ \App\Models\Page::count() }}</h4>
                        </div>
                        <div class="p-3 bg-indigo-100 rounded-lg text-indigo-600">
                            <i class="fa-solid fa-file-lines text-2xl"></i>
                        </div>
                    </div>
                    <a href="{{ route('admin.pages.index') }}" class="mt-4 text-xs text-indigo-600 font-bold flex items-center hover:underline">
                        LIHAT SEMUA <i class="fa-solid fa-arrow-right ml-1"></i>
                    </a>
                </div>

                {{-- Card Kelola Berita --}}
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase">Total Berita</p>
                            <h4 class="text-3xl font-bold text-gray-800 mt-1">{{ \App\Models\News::count() }}</h4>
                        </div>
                        <div class="p-3 bg-red-100 rounded-lg text-red-600">
                            <i class="fa-solid fa-newspaper text-2xl"></i>
                        </div>
                    </div>
                    <a href="{{ route('admin.news.index') }}" class="mt-4 text-xs text-red-600 font-bold flex items-center hover:underline">
                        KELOLA BERITA <i class="fa-solid fa-arrow-right ml-1"></i>
                    </a>
                </div>

                {{-- Card Kelola Agenda --}}
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase">Agenda Aktif</p>
                            <h4 class="text-3xl font-bold text-gray-800 mt-1">{{ \App\Models\Agenda::count() }}</h4>
                        </div>
                        <div class="p-3 bg-amber-100 rounded-lg text-amber-600">
                            <i class="fa-solid fa-calendar-check text-2xl"></i>
                        </div>
                    </div>
                    <a href="{{ route('admin.agendas.index') }}" class="mt-4 text-xs text-amber-600 font-bold flex items-center hover:underline">
                        CEK JADWAL <i class="fa-solid fa-arrow-right ml-1"></i>
                    </a>
                </div>

                {{-- Card Galeri --}}
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase">Foto Galeri</p>
                            <h4 class="text-3xl font-bold text-gray-800 mt-1">{{ \App\Models\Gallery::count() }}</h4>
                        </div>
                        <div class="p-3 bg-green-100 rounded-lg text-green-600">
                            <i class="fa-solid fa-images text-2xl"></i>
                        </div>
                    </div>
                    <a href="{{ route('admin.galleries.index') }}" class="mt-4 text-xs text-green-600 font-bold flex items-center hover:underline">
                        LIHAT GALERI <i class="fa-solid fa-arrow-right ml-1"></i>
                    </a>
                </div>

            </div>

            {{-- Baris Kedua: Aktivitas Terakhir --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                {{-- List Berita Terbaru --}}
                <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-5 border-b border-gray-50 flex items-center justify-between bg-gray-50">
                        <h4 class="font-bold text-gray-700 uppercase text-xs tracking-widest flex items-center">
                            <i class="fa-solid fa-clock-rotate-left mr-2"></i> Berita Terbaru
                        </h4>
                    </div>
                    <div class="p-0">
                        <table class="min-w-full divide-y divide-gray-100 text-left">
                            <thead class="bg-white">
                                <tr>
                                    <th class="px-6 py-3 text-[10px] font-bold text-gray-400 uppercase">Judul</th>
                                    <th class="px-6 py-3 text-[10px] font-bold text-gray-400 uppercase">Kategori</th>
                                    <th class="px-6 py-3 text-[10px] font-bold text-gray-400 uppercase text-right">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse(\App\Models\News::with('category')->latest()->take(5)->get() as $n)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 text-sm text-gray-700 font-medium">{{ Str::limit($n->title, 40) }}</td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 bg-red-50 text-red-600 text-[10px] font-bold rounded uppercase">{{ $n->category->name ?? 'Tanpa Kategori' }}</span>
                                    </td>
                                    <td class="px-6 py-4 text-xs text-gray-400 text-right">{{ $n->created_at->diffForHumans() }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="3" class="px-6 py-8 text-center text-gray-400 italic">Belum ada berita.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Quick Actions --}}
                <div class="bg-blue-700 rounded-xl shadow-lg p-6 text-white relative overflow-hidden">
                    <div class="relative z-10">
                        <h4 class="font-bold text-lg mb-4">Aksi Cepat</h4>
                        <div class="space-y-3">
                            <a href="{{ route('admin.news.create') }}" class="flex items-center p-3 bg-white/10 rounded-lg hover:bg-white/20 transition border border-white/10">
                                <i class="fa-solid fa-pen-to-square mr-3"></i> Tulis Berita Baru
                            </a>
                            <a href="{{ route('admin.pages.create') }}" class="flex items-center p-3 bg-white/10 rounded-lg hover:bg-white/20 transition border border-white/10">
                                <i class="fa-solid fa-file-circle-plus mr-3"></i> Buat Halaman Baru
                            </a>
                            <a href="{{ route('admin.agendas.create') }}" class="flex items-center p-3 bg-white/10 rounded-lg hover:bg-white/20 transition border border-white/10">
                                <i class="fa-solid fa-calendar-plus mr-3"></i> Input Agenda Baru
                            </a>
                        </div>
                    </div>
                    {{-- Dekorasi Ikon Besar di Background --}}
                    <i class="fa-solid fa-rocket absolute -bottom-4 -right-4 text-9xl opacity-10 -rotate-12"></i>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>