<x-frontend-layout :page_title="$page_title">

    <div class="max-w-4xl mx-auto px-4 py-12">

        <div class="bg-white rounded-xl shadow-md overflow-hidden">

            <div class="h-96 bg-gray-100">
                @if($commissioner->photo_path)
                    <img src="{{ Storage::url($commissioner->photo_path) }}"
                         class="w-full h-full object-cover object-top"
                         alt="{{ $commissioner->name }}">
                @endif
            </div>

            <div class="p-8">
                <span class="inline-block bg-red-600 text-white text-xs font-bold px-3 py-1 rounded uppercase">
                    Pejabat KI
                </span>

                <h1 class="text-3xl font-bold mt-4">
                    {{ $commissioner->name }}
                </h1>

                <p class="text-xl text-red-600 font-medium mb-6">
                    {{ $commissioner->position }}
                </p>

                <div class="prose max-w-none">
                    {!! nl2br(e($commissioner->bio)) !!}
                </div>
                @if ($commissioner->photo_secondary)
                    <img src="{{ asset('storage/' . $commissioner->photo_secondary) }}"
                        alt="Foto Tambahan">
                @endif
                <div class="mt-10">
                    <a href="{{ route('commissioner.index') }}"
                       class="text-indigo-700 font-semibold hover:underline">
                        ← Kembali ke Profil Komisioner
                    </a>
                </div>
            </div>

        </div>

    </div>

</x-frontend-layout>
